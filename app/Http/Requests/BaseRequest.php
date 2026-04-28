<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Foundation\Http\FormRequest;

class BaseRequest extends FormRequest
{
    use Authorizable;
}
