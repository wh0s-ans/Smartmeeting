<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoursFichier extends Model
{
    protected $table    = 'cours_fichiers';
    protected $fillable = ['cours_id','uploaded_by','nom_original','nom_fichier','type_mime','taille'];

    public function cours()      { return $this->belongsTo(Cours::class); }
    public function uploader()   { return $this->belongsTo(User::class, 'uploaded_by'); }

    /* ---- helpers ---- */
    public function getTailleFormateeAttribute(): string
    {
        $bytes = $this->taille;
        if ($bytes < 1024)       return $bytes . ' o';
        if ($bytes < 1048576)    return round($bytes / 1024, 1) . ' Ko';
        return round($bytes / 1048576, 1) . ' Mo';
    }

    public function getIconeAttribute(): string
    {
        return match(true) {
            str_contains($this->type_mime, 'pdf')        => 'fa-file-pdf',
            str_contains($this->type_mime, 'word')       => 'fa-file-word',
            str_contains($this->type_mime, 'spreadsheet')
                || str_contains($this->type_mime, 'excel') => 'fa-file-excel',
            str_contains($this->type_mime, 'presentation')
                || str_contains($this->type_mime, 'powerpoint') => 'fa-file-powerpoint',
            str_contains($this->type_mime, 'image')      => 'fa-file-image',
            str_contains($this->type_mime, 'zip')
                || str_contains($this->type_mime, 'rar')  => 'fa-file-zipper',
            default                                       => 'fa-file',
        };
    }

    public function getCouleurAttribute(): string
    {
        return match(true) {
            str_contains($this->type_mime, 'pdf')              => '#DC2626',
            str_contains($this->type_mime, 'word')             => '#2563EB',
            str_contains($this->type_mime, 'spreadsheet')
                || str_contains($this->type_mime, 'excel')     => '#16A34A',
            str_contains($this->type_mime, 'presentation')
                || str_contains($this->type_mime, 'powerpoint')=> '#D97706',
            str_contains($this->type_mime, 'image')            => '#7C3AED',
            default                                            => '#64748B',
        };
    }
}
