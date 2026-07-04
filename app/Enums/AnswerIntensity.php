<?php
namespace App\Enums;

enum AnswerIntensity: int
{
    case NEVER = 0;       
    case RARELY = 1;      
    case OFTEN = 2;       
    case VERY_OFTEN = 3; 
}