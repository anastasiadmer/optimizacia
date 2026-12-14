<?php
require __DIR__.'/vendor/autoload.php';
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
class StudyChat implements MessageComponentInterface {
    private SplObjectStorage $clients;
    public function __construct(){ $this->clients=new SplObjectStorage(); }
    public function onOpen(ConnectionInterface $conn){$this->clients->attach($conn);}
    public function onMessage(ConnectionInterface $from,$msg){
        $text=trim((string)$msg);if($text===''||strlen($text)>2048)return;
        foreach($this->clients as $client){$client->send('Участник '.$from->resourceId.': '.$text);}
    }
    public function onClose(ConnectionInterface $conn){$this->clients->detach($conn);}
    public function onError(ConnectionInterface $conn,Exception $e){$conn->close();}
}
IoServer::factory(new HttpServer(new WsServer(new StudyChat())),8082,'127.0.0.1')->run();
