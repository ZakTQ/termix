<?php

error_reporting(E_ALL);
set_time_limit(0);

$address = 'tcp://127.0.0.1:8888';

$socket = stream_socket_server(
    $address,$errNo,$errStr
);

if(!$socket)
{
	echo "$errStr ($errNo)<br/>\n";
}else{
    echo "Сервер запущен на $address\n";
    
    while($client  =
    	stream_socket_accept($socket,-1)){

        echo "Клиент подключился\n";

        while( $buf = 
        fread($client,1024)){
        fwrite($client,'re: ' . $buf);
        }        

        fclose($client);
    }

    fclose($socket);
}
