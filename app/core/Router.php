<?php
class Router {
    private array $routes=[];
    public function get(string $p,callable $h):void{$this->routes[]=['method'=>'GET','path'=>$p,'handler'=>$h];}
    public function post(string $p,callable $h):void{$this->routes[]=['method'=>'POST','path'=>$p,'handler'=>$h];}
    public function dispatch():void{
        $method=$_SERVER['REQUEST_METHOD'];
        $uri=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
        $base=rtrim(dirname($_SERVER['SCRIPT_NAME']),'/');
        $uri='/'.ltrim(substr($uri,strlen($base)),'/');
        if($uri==='')$uri='/';
        foreach($this->routes as $r){
            if($r['method']!==$method)continue;
            $pat='#^'.preg_replace('/\{([a-z_]+)\}/','(?P<$1>[^/]+)',$r['path']).'$#';
            if(preg_match($pat,$uri,$m)){
                call_user_func($r['handler'],array_filter($m,'is_string',ARRAY_FILTER_USE_KEY));return;
            }
        }
        http_response_code(404);require ROOT_PATH.'/app/views/shared/404.php';
    }
}
