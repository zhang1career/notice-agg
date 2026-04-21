<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasMillisTimestamps;
use Illuminate\Database\Eloquent\Model;

class NoticeRecord extends Model
{
    use HasMillisTimestamps;

    public $timestamps = false;

    protected $table = 'record';

    protected $fillable = [
        'ext_id',
        'dk',
        'subject',
        'content',
        'idem_key',
        'status',
        'provider_msg',
        'keepcon_msg_id',
        'keepcon_seq',
        'ct',
        'ut',
    ];

    protected function casts(): array
    {
        return [
            'ext_id' => 'integer',
            'idem_key' => 'integer',
            'status' => 'integer',
            'keepcon_msg_id' => 'integer',
            'keepcon_seq' => 'integer',
            'ct' => 'integer',
            'ut' => 'integer',
        ];
    }
}
