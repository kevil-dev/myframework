<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;

class UserController {

    public function profile(Request $request){
        Response::json([
            'method' => $request->method(),
            'id' => $request->query('id')
        ]);
    }
    public function login(Request $request): void {
    Response::json([
        'message' => 'login endpoint hit',
        'method' => $request->method()
    ]);
}
    
}