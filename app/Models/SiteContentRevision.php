<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContentRevision extends Model
{
    protected $table = 'site_content_revisions';

    protected $fillable = ['group', 'snapshot', 'changed_keys', 'changed_by'];

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
