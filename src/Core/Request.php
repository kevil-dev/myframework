<?php

namespace App\Core;

class Request{
    // private $get = $_GET;
    // private $post = $_POST;
    // private $server = $_SERVER;

    // public function __construct($get,$post,$server)
    // {
    //     $this->get = $get;
    //     $this->post = $post;
    //     $this->server = $server;
    // }

    /*
        cannot pass super global variables in the variable
        not to pass the supergloabal variables in the constructor as parameters 
    */
    private array $get;
    private array $post;
    private array $server;

    public function __construct(){
        $this->get = $_GET;
        $this->post = $_POST;
        $this->server = $_SERVER;
    }

    public function query(string $key): mixed
    {
        return $this->query[$key] ?? null;
    }  
    public function input(string $key): mixed
    {
        return $this->input[$key] ?? null;
    }  

    public function method():string{
        return $this->server['REQUEST_METHOD'];
    }



}