<?php

namespace App\Models\Question;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    protected $table = 'question';

    // semua pertanyaan aktif
    public function getPertanyaan(): array
    {
        return $this->select('id, question as name')
            ->where('active', 1)
            ->orderBy('id')
            ->findAll();
    }
}