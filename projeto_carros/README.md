# Cadastro de Carros (PHP + MySQL)

Projeto da disciplina de Orientação a Objetos - IFPR Foz do Iguaçu.

## Como executar
1. Importe `banco_carros.sql` no phpMyAdmin (http://localhost/phpmyadmin).
2. Usuário: `root` | Senha: `bancodedados` (altere em `util/Conexao.php` se for diferente).
3. No terminal, dentro da pasta do projeto: `php execucao.php`

## Estrutura
- `modelo/`: classes do objeto (Exibivel, Veiculo, Carro)
- `dao/`: acesso ao banco (InterfaceDao, CarroDao)
- `util/`: conexão, leitura/validação de dados e listas de opções
- `execucao.php`: menu do programa
- `banco_carros.sql`: script de criação do banco

## Funcionalidades
Inserir, listar, buscar por ID, atualizar preço e excluir (com confirmação).
Modelo e cor são escolhidos em listas; ano, placa e preço são digitados e validados.
