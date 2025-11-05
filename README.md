# Visão Geral de PHP

## Tipos de dados em PHP

- String
- Int
- Float
- Boolean
- Array
- Object
- Null

## Operadores

`=` -> Atribuição  
`+, -, *, /, %, ** ->` Operadores aritméticos  
`>, <, ==, !=, <=, >=` -> Operadores de comparação

## Estruturas de Controle

if, else, else if/elseif -> Condições  
for, while, do-while, foreach -> Loops  
break -> Quebra de loops  
continue -> Continuar loop  

---

## Arrays

### Arrays Associativos

```php
$pessoa = {
    "nome" => "Fabricio",
    "idade" => 32,
    "cidade" => "Maricá"
}

echo $pessoa["nome"];
```

## Funções

```php
function saudacao($nome) {
    return "Olá, $nome";
}

echo saudacao("Fabricio");
```
