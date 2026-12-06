<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['company_name', 'about', 'vision_mission', 'address', 'email', 'phone'])]
class CompanyProfile extends Model {}