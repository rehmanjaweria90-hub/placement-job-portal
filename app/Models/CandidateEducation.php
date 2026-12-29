<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateEducation extends Model
{
    // Laravel would guess 'candidate_education', so we name the table.
    protected $table = 'candidate_educations';

    protected $fillable = ['institution', 'degree', 'start_year', 'end_year'];
}