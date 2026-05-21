# Sistema de Cura com Construtor

Este exercício refatora o sistema de cura entre Players utilizando **construtor** (`__construct`) em vez de setters para inicializar os atributos.

## Enunciado

Crie uma classe `Player` que represente um personagem com sistema de cura.

A classe deve conter os seguintes atributos privados:

- `$nome` — nome do jogador
- `$vida` — pontos de vida
- `$cura` — quantidade de vida que o jogador recupera ao curar

A classe deve utilizar um **construtor** para receber e inicializar todos os atributos no momento da criação do objeto.

Métodos necessários:

1. **`curarAlvo($alvo)`** — verifica se o alvo está vivo (vida > 0). Se estiver, aplica a cura chamando `receberCura()`. Caso contrário, exibe uma mensagem informando que o alvo morreu.
2. **`receberCura($valor)`** — incrementa a vida do jogador com o valor recebido.
3. **`mostrarVida()`** — exibe o nome e a vida atual do jogador. Se a vida for 0 ou menor, informa que o jogador morreu.

Getters devem ser fornecidos para leitura dos atributos.

No programa principal:

- Crie dois objetos `Player` passando nome, vida e cura diretamente no construtor.
- Um dos jogadores deve curar o outro.
- Exiba o status final do jogador que foi curado.

## Exemplo de Saída

```
Luciano sobreviveu e ficou com 30 de vida!
```

## Resolução

Foi utilizado o **Constructor Property Promotion** (PHP 8+) para declarar e inicializar os atributos diretamente no construtor, eliminando a necessidade de setters. Os getters foram mantidos para acesso externo aos valores.

```php
class Player
{
    public function __construct(
        private string $nome,
        private int $vida,
        private int $cura
    ) {}
}
```

O método `curarAlvo()` verifica a vida do alvo antes de aplicar a cura, e o método `mostrarVida()` decide a mensagem com base no estado do jogador.

## Diferenças deste Código

| Antes (setters) | Depois (construtor) |
|---|---|
| `$player = new Player()` | `$player = new Player("Romário", 100, 25)` |
| `$player->setNome("Romário")` | Atribuído no construtor |
| `$player->setVida(100)` | Atribuído no construtor |
| 3 linhas para inicializar | 1 linha para inicializar |
| Atributo podia ficar sem valor | Obrigatório passar todos os parâmetros |
