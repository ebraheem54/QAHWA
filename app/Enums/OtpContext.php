<?php

namespace App\Enums;

enum OtpContext: string
{
    case REGISTER = 'register';
    case FORGET_PASSWORD =  'forget_password' ;

}