<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactMessage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message', 'locale', 'ip_address', 'read_at',
    ];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public static function subjectOptions(): array
    {
        return [
            'web' => __('portfolio.contact.form.subjectWeb'),
            'design' => __('portfolio.contact.form.subjectDesign'),
            'seo' => __('portfolio.contact.form.subjectSeo'),
            'consulting' => __('portfolio.contact.form.subjectConsulting'),
            'other' => __('portfolio.contact.form.subjectOther'),
        ];
    }

    public function subjectLabel(): string
    {
        return self::subjectOptions()[$this->subject] ?? $this->subject;
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    public function markAsRead(): void
    {
        if ($this->isUnread()) {
            $this->update(['read_at' => now()]);
        }
    }
}
