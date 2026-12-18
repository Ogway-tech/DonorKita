<?php

namespace App\Models;

use Database\Factories\BloodRequestFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class BloodRequest extends Model
{
    /** @use HasFactory<BloodRequestFactory> */
    use HasFactory;

    public const BLOOD_TYPES = ['A', 'B', 'AB', 'O'];

    public const RHESUS_TYPES = ['+', '-'];

    public const URGENCY_NORMAL = 'normal';

    public const URGENCY_URGENT = 'urgent';

    public const URGENCIES = [self::URGENCY_NORMAL, self::URGENCY_URGENT];

    public const STATUS_NEEDED = 'needed';

    public const STATUS_FULFILLED = 'fulfilled';

    public const STATUSES = [self::STATUS_NEEDED, self::STATUS_FULFILLED];

    /**
     * Atribut yang dapat diisi secara massal.
     * user_id tidak termasuk: selalu diisi dari akun yang login di controller.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_name',
        'blood_type',
        'rhesus',
        'bags_needed',
        'hospital_name',
        'hospital_address',
        'deadline',
        'urgency',
        'contact_name',
        'contact_phone',
        'notes',
        'status',
    ];

    /**
     * Atribut tambahan yang dihitung.
     *
     * @var list<string>
     */
    protected $appends = [
        'blood_label',
        'effective_status',
        'effective_status_label',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'bags_needed' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Label golongan darah gabungan, contoh: "O+", "AB-".
     */
    protected function bloodLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->blood_type.$this->rhesus);
    }

    /**
     * Permintaan dianggap kedaluwarsa jika masih berstatus needed dan deadline sudah lewat.
     * Data historis tidak dihapus, hanya status efektifnya dihitung.
     */
    public function isExpired(): bool
    {
        return $this->status === self::STATUS_NEEDED
            && $this->deadline !== null
            && $this->deadline->isPast();
    }

    /**
     * Status efektif: fulfilled, expired, atau needed.
     */
    protected function effectiveStatus(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->status === self::STATUS_FULFILLED) {
                return self::STATUS_FULFILLED;
            }

            return $this->isExpired() ? 'expired' : self::STATUS_NEEDED;
        });
    }

    protected function effectiveStatusLabel(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->effective_status) {
            self::STATUS_FULFILLED => 'Terpenuhi',
            'expired' => 'Kedaluwarsa',
            default => 'Dibutuhkan',
        });
    }

    public function deadlineLabel(): string
    {
        if (! $this->deadline) {
            return '-';
        }

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        return $this->deadline->format('d').' '.$months[(int) $this->deadline->format('n')].' '.$this->deadline->format('Y, H:i').' WIB';
    }

    /**
     * Cek apakah pengguna tertentu adalah pemilik atau admin.
     */
    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && ($user->isAdmin() || $this->user_id === $user->id);
    }

    /**
     * Normalisasi nomor telepon Indonesia menjadi awalan 62 untuk tautan wa.me.
     */
    public static function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    protected function whatsappNumber(): Attribute
    {
        return Attribute::get(fn (): string => self::normalizePhone($this->contact_phone));
    }

    protected function whatsappUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $message = "Halo {$this->contact_name}, saya melihat permintaan darah untuk pasien {$this->patient_name} di {$this->hospital_name} melalui DonorKita. Saya ingin membantu.";

            return 'https://wa.me/'.$this->whatsapp_number.'?text='.rawurlencode($message);
        });
    }

    /**
     * Hanya permintaan berstatus needed dengan deadline belum lewat yang dianggap aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_NEEDED)
            ->where('deadline', '>=', now());
    }

    public function scopeFulfilled(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_FULFILLED);
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_NEEDED)
            ->where('deadline', '<', now());
    }

    public function scopeUrgent(Builder $query): Builder
    {
        return $query->where('urgency', self::URGENCY_URGENT);
    }

    /**
     * Filter, pencarian, dan pengurutan daftar permintaan darah.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $status = $filters['status'] ?? null;
        $sort = $filters['sort'] ?? 'latest';

        return $query
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters) {
                $search = trim((string) $filters['q']);

                $query->where(function (Builder $query) use ($search) {
                    $query->where('hospital_name', 'like', '%'.$search.'%')
                        ->orWhere('patient_name', 'like', '%'.$search.'%');
                });
            })
            ->when(filled($filters['blood_type'] ?? null), fn (Builder $query) => $query->where('blood_type', $filters['blood_type']))
            ->when(filled($filters['rhesus'] ?? null), fn (Builder $query) => $query->where('rhesus', $filters['rhesus']))
            ->when(filled($filters['hospital'] ?? null), fn (Builder $query) => $query->where('hospital_name', $filters['hospital']))
            ->when($status === self::STATUS_NEEDED, fn (Builder $query) => $query->active())
            ->when($status === self::STATUS_FULFILLED, fn (Builder $query) => $query->fulfilled())
            ->when($status === 'expired', fn (Builder $query) => $query->expired())
            ->when(filled($filters['urgency'] ?? null), fn (Builder $query) => $query->where('urgency', $filters['urgency']))
            ->when(
                $sort === 'deadline',
                fn (Builder $query) => $query->orderBy('deadline')->orderBy('id'),
                fn (Builder $query) => $query->latest()->latest('id'),
            );
    }

    /**
     * Daftar nama rumah sakit unik untuk dropdown filter.
     *
     * @return Collection<int, string>
     */
    public static function hospitalNames(): Collection
    {
        return static::query()
            ->select('hospital_name')
            ->distinct()
            ->orderBy('hospital_name')
            ->pluck('hospital_name');
    }
}
