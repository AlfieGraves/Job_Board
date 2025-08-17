<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job_listings';
    protected $fillable = [
        'user_id','title','company_name','location','type','description','salary_range','tags','expires_at'
    ];
    protected $casts = ['expires_at' => 'datetime'];

    public function owner(){ return $this->belongsTo(User::class, 'user_id'); }
    public function applications(){ return $this->hasMany(Application::class, 'job_listing_id'); }

    public function scopeActive($q){ return $q->where('expires_at','>=',now()); }
    public function scopeFilter($q, array $f){
        if(!empty($f['q'])) $q->where(fn($qq)=>$qq
            ->where('title','like',"%{$f['q']}%")->orWhere('description','like',"%{$f['q']}%"));
        if(!empty($f['location'])) $q->where('location','like',"%{$f['location']}%");
        if(!empty($f['type'])) $q->where('type',$f['type']);
        if(!empty($f['tags'])) $q->where('tags','like',"%{$f['tags']}%");
        return $q;
    }
}
