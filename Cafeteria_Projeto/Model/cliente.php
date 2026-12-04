<?php
    namespace Cafeteria\Projeto\model;
 
    class Veterinario{
        //Atributo é private = Encapsulamento
        private int $codigo;
        private string $nome;
        private string $telefone;
        private string $cpf;
        private string $email;
        private string $senha;

        public function __construct(){
            $this->codigo   = 0;
            $this->nome     = "";
            $this->telefone = "";
            $this->cpf  = 0;
            $this->email = "";
            $this->senha = "";

        }//fim do construtor
 
        public function __get(string $dado):mixed
        {
            return $this->dado;
        }//fim do get
 
        public function __set(string $variavel, string $novoDado):void
        {
            $this->variavel = $novoDado;
        }//fim do set
 
        public function imprimir():string
        {
            return "<br>Código: ".$this->codigo.
                   "<br>Nome: ".$this->nome.
                   "<br>Telefone: ".$this->telefone.
                   "<br>Salário: ".$this->cpf.
                   "<br>Endereço: ".$this->email.
                   "<br>Endereço: ".$this->senha;
        }//fim do método imprimir
    }//fim da classe
?>