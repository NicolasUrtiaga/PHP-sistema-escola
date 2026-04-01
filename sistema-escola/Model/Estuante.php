<?php
class Estudante{


    private $conn;
    private $table = "estudantes";

    public function __construct($db){ //nome da tabela no MYSQL
        $this ->conn = $db; //conn= instância o banco de dados
    }

    //listar todos os estudantes (READ)
    public function buscarTodos(){
        $query = "SELECT + FROM" .$this->table . "ORDER BY nome ASC"; //ASC: Ordem alfabética
        $stmt = $this->conn->prepare($query); //prepara a consulta SQL
        $stmt-> execute(); //executa a consulta SQL
        return $stmt->fecthALL(PDO::FETCH_ASSOC);
        
    }

    //salvar novo estudante (CREATE)

    public function salvar($dados){
        $query = "INSERT INT" .$this->table . "(nome, email, matricula) VALUES (:nome, :email, :matricula)";
        //: serve para a segurança do banco de dados
        $stmt = $this->conn->prepare($query);

        //Blindar SQL
        $stmt -> bindParam(':nome', $$dados['nome']);
        $stmt -> bindParam(':email', $$dados['email']);
        $stmt -> bindParam(':matricula', $$dados['matricula']);

        return $stmt->execute();
    }

}
?>