<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppLead extends Model
{
    protected $table = 'whatsapp_leads';

    protected $fillable = [
        'source',
        'page',
        'locale',
        'referrer',
        'user_agent',
        'ip_hash',
        'utm_source',
        'utm_medium',
        'utm_campaign',
    ];
}
