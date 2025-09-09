<?php
// Estrategia
interface OutputStrategy { public function show(string $msg): void; }

// Estrategias concretas
class ConsoleOutput implements OutputStrategy {
    public function show(string $msg): void { echo "Consola: $msg<br>"; }
}
class JsonOutput implements OutputStrategy {
    public function show(string $msg): void { 
        echo "<pre>" . json_encode(["mensaje"=>$msg], JSON_PRETTY_PRINT) . "</pre><br>"; 
    }
}
class FileOutput implements OutputStrategy {
    public function show(string $msg): void { 
        file_put_contents("salida.txt", $msg."\n", FILE_APPEND);
        echo "Archivo TXT: mensaje guardado en salida.txt<br>";
    }
}

// Contexto
class Printer {
    public function __construct(private OutputStrategy $s) {}
    public function set(OutputStrategy $s){ $this->s=$s; }
    public function print(string $msg){ $this->s->show($msg); }
}

// --- Uso ---
$printer = new Printer(new ConsoleOutput());
$printer->print("Hola Strategy");

$printer->set(new JsonOutput());
$printer->print("Hola Strategy");

$printer->set(new FileOutput());
$printer->print("Hola Strategy");
