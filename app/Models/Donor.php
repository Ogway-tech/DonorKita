<?php

namespace App\Models;

use Database\Factories\DonorFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donor extends Model
{
    /** @use HasFactory<DonorFactory> */
    use HasFactory;

    public const BLOOD_TYPES = ['A', 'B', 'AB', 'O'];

    public const RHESUS_TYPES = ['+', '-'];

    public const AVAILABILITY_AVAILABLE = 'available';

    public const AVAILABILITY_UNAVAILABLE = 'unavailable';

    public const AVAILABILITIES = [self::AVAILABILITY_AVAILABLE, self::AVAILABILITY_UNAVAILABLE];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'blood_type',
        'rhesus',
        'contact_phone',
        'city',
        'availability',
        'notes',
    ];

    /**
     * @var list<string>
     */
    protected $appends = [
        'blood_label',
        'availability_label',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function bloodLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->blood_type.$this->rhesus);
    }

    protected function availabilityLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->availability === self::AVAILABILITY_AVAILABLE
            ? 'Bersedia Donor'
            : 'Tidak Bersedia');
    }

    protected function whatsappNumber(): Attribute
    {
        return Attribute::get(fn (): string => BloodRequest::normalizePhone($this->contact_phone));
    }

    protected function whatsappUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $message = "Halo {$this->user?->name}, saya melihat profil pendonor Anda di DonorKita. Apakah Anda bersedia untuk donor darah?";

            return 'https://wa.me/'.$this->whatsapp_number.'?text='.rawurlencode($message);
        });
    }
}
