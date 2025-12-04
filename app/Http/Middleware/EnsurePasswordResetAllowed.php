<?php

namespace App\Http\Middleware;

use App\Services\ApiResponseService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordResetAllowed
{
    protected $apiResponseService;
    public function __construct(ApiResponseService $apiResponseService)
    {
        $this->apiResponseService = $apiResponseService;
    }
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {       
        $email = $request->input('email');
            
            if(!Cache::has("verified_{$email}")){
                   return $this->apiResponseService->error('Unauthorized',null,401) ;
               }
            
     return $next($request);
    }
}