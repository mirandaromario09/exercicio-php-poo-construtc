# Introdução à POO em PHP

Este repositório contém 5 exercícios práticos de **Programação Orientada a Objetos (POO)** em PHP, com foco no treinamento de **encapsulamento com getters e setters**. Os exercícios evoluem progressivamente em complexidade, partindo de uma classe simples até a interação entre múltiplos objetos com gerenciamento de recursos.

> **Nota:** Este estudo dá continuidade ao exercício introdutório de POO feito anteriormente, aprofundando o uso de atributos privados e métodos de acesso.

## Imagens de Fluxo

Cada imagem mostra o fluxo de execução dos exercícios, ajudando a visualizar a lógica por trás do código antes mesmo de lê-lo.

- **fluxo-exercicio-1.png** — Fluxo do Exercício 1 (classe Bow)
- **fluxo-exercicio-2-e-3.png** — Fluxo dos Exercícios 2 e 3 (sistema de ataque entre Players)
- **fluxo-exercicio-4-e-5.png** — Fluxo dos Exercícios 4 e 5 (sistema de cura e habilidade com mana)

---

## Exercício 1 — Classe Bow (Arco)

### Enunciado

Crie uma classe chamada `Bow` que represente um arco em um jogo.

A classe deve conter os seguintes atributos:

- `$nomeBase` — nome do arco
- `$physicalDamage` — dano físico
- `$criticalChance` — chance de crítico
- `$attackSpeed` — velocidade de ataque

E os seguintes métodos:

1. **`atacar()`** — exibe uma mensagem informando que o arco atacou.
2. **`mostrarDPS()`** — calcula e retorna o DPS (dano físico x velocidade de ataque).
3. **`ehCritico()`** — verifica se a chance de crítico é maior ou igual a 5. Se sim, exibe `"Alta chance de crítico!"`, caso contrário exibe `"Baixa chance de crítico!"`.

No programa principal:

- Crie um objeto `Bow`, defina seus atributos, chame `atacar()`, exiba o DPS e verifique se o ataque é crítico.

### Resolução

Foi criada a classe `Bow` com todos os atributos como `private` e seus respectivos getters e setters. O método `mostrarDPS()` retorna um valor numérico (não exibe diretamente), permitindo que o resultado seja usado onde for conveniente. O método `ehCritico()` usa uma estrutura `if/else` para classificar a chance de crítico.

```php
$bow = new Bow();
$bow->setNomeBase("Short Bow");
$bow->setPhysicalDamage(10);
$bow->setCriticalChance(5);
$bow->setAttackSpeed(5);
```

---

## Exercício 2 — Classe Player (Ataque)

### Enunciado

Crie uma classe `Player` que represente um personagem em um jogo.

A classe deve conter os seguintes atributos:

- `$nome` — nome do jogador
- `$vida` — pontos de vida
- `$dano` — quantidade de dano que o jogador causa

E os seguintes métodos:

1. **`atacar()`** — exibe uma mensagem informando que o jogador atacou causando X de dano.
2. **`receberDano($valor)`** — reduz a vida do jogador com base no valor recebido.
3. **`mostrarVida()`** — exibe a vida atual do jogador.
4. **`estaVivo()`** — verifica se a vida é maior que zero. Se sim, exibe `"O player esta vivo!"`, caso contrário exibe `"O player morreu!"`.

No programa principal:

- Crie um objeto `Player`, defina nome, vida e dano, faça-o atacar, receber dano, exibir a vida restante e verificar se ainda está vivo.

### Resolução

Classe `Player` com atributos privados e métodos de acesso. Diferente do Exercício 1, aqui o método `estaVivo()` introduz uma **verificação de estado** que muda a saída conforme o valor da vida. O método `receberDano()` utiliza o operador `-=` para reduzir a vida de forma direta.

```php
$player = new Player();
$player->setNome("Romário");
$player->setVida(100);
$player->setDano(20);
```

---

## Exercício 3 — Sistema de Ataque entre Players

### Enunciado

Crie uma classe `Player` que represente um personagem em um jogo de batalha.

A classe deve conter os seguintes atributos:

- `$nome` — nome do jogador
- `$vida` — pontos de vida
- `$dano` — quantidade de dano que o jogador causa

E os seguintes métodos:

1. **`atacar($alvo)`** — exibe uma mensagem informando que o jogador atacou o alvo, causando X de dano. Em seguida, chama o método `receberDano()` do alvo, passando o valor do dano.
2. **`receberDano($valor)`** — reduz a vida do jogador com base no valor recebido.
3. **`mostrarVida()`** — exibe a vida atual do jogador.
4. **`estaVivo()`** — verifica se a vida é maior que zero. Se sim, exibe `"Player está vivo"`, caso contrário exibe `"Player morreu"`.

No programa principal:

- Crie dois objetos `Player` com nomes, vida e dano diferentes.
- Faça um dos jogadores atacar o outro.
- Exiba a vida restante do jogador que foi atacado.
- Verifique se ele ainda está vivo.

### Resolução

A grande novidade deste exercício é a **interação entre objetos**. O método `atacar()` recebe outro objeto `Player` como parâmetro (`$alvo`) e chama o método `receberDano()` desse alvo. Isso demonstra como objetos podem se comunicar entre si através de métodos.

```php
$player1->atacar($player2);
$player2->mostrarVida();
$player2->estaVivo();
```

---

## Exercício 4 — Sistema de Cura entre Players

### Enunciado

Baseando-se no Exercício 3, crie uma classe `Player` com um sistema de **cura** em vez de ataque.

A classe deve conter os seguintes atributos:

- `$nome` — nome do jogador
- `$vida` — pontos de vida
- `$cura` — quantidade de vida que o jogador recupera

E os seguintes métodos:

1. **`curar($alvo)`** — verifica se o alvo **está vivo**. Se estiver vivo, cura o alvo e exibe uma mensagem informando quanto de vida foi recuperado. Se o alvo estiver morto, exibe uma mensagem dizendo que não é possível curar um jogador morto.
2. **`receberCura($valor)`** — aumenta a vida do jogador com base no valor recebido.
3. **`mostrarVida()`** — exibe a vida atual do jogador.
4. **`estaVivo()`** — verifica se a vida é maior que zero. Se sim, exive `"Esta vivo!"`, caso contrário exibe `"Morreu!"`.

No programa principal:

- Crie dois objetos `Player` com nomes, vida e cura diferentes.
- Faça um dos jogadores **curar** o outro.
- Exiba a vida restante do jogador que foi curado.
- Verifique se ele ainda está vivo.

### Resolução

Este exercício introduz uma **validação importante**: o método `curar()` verifica se o alvo está vivo antes de aplicar a cura, usando `if ($alvo->getVida() > 0)`. Isso resolve um problema de lógica — não faz sentido curar um jogador morto. O operador `+=` é usado em `receberCura()` para incrementar a vida.

```php
$player1->curar($player2);
$player2->mostrarVida();
```

---

## Exercício 5 — Sistema de Habilidade com Mana

### Enunciado

Baseando-se nos exercícios anteriores, crie uma classe `Player` com um sistema de **habilidade especial** que consome mana.

A classe deve conter os seguintes atributos:

- `$nome` — nome do jogador
- `$vida` — pontos de vida
- `$mana_pull` — quantidade total de mana disponível
- `$custo_mana` — custo de mana para usar a habilidade
- `$dano` — dano causado pela habilidade

E os seguintes métodos:

1. **`usarSkill($alvo)`** — verifica se o jogador tem mana suficiente (`mana_pull >= custo_mana`). Se tiver, causa dano no alvo e reduz a mana. Caso contrário, exibe uma mensagem informando que não há mana suficiente.
2. **`receberDano($valor)`** — reduz a vida do jogador com base no valor recebido.
3. **`mostrarStatus()`** — exibe a vida e a mana atual do jogador.

No programa principal:

- Crie dois objetos `Player` com atributos diferentes.
- Faça um dos jogadores usar a habilidade contra o outro.
- Exiba o status (vida e mana) de ambos os jogadores após a ação.

### Resolução

Este exercício gerencia **dois recursos simultaneamente**: vida e mana. O método `usarSkill()` verifica se há mana suficiente, aplica dano ao alvo e **deduz o custo de mana** do próprio jogador. Caso a mana seja insuficiente, o jogo é encerrado com `die()`. O método `mostrarStatus()` combina a exibição de vida e mana em um só lugar, simplificando o código principal.

```php
$player1->usarSkill($player2);
$player1->mostrarStatus();
$player2->mostrarStatus();
```

---

## Conceitos Abordados

- **Classes e objetos** — criação de instâncias a partir de uma classe
- **Atributos e métodos** — definição de propriedades e comportamentos
- **Encapsulamento** — atributos privados com getters e setters
- **Interação entre objetos** — métodos que recebem outros objetos como parâmetro
- **Estruturas condicionais** — validação de estado antes de executar ações
- **Operadores aritméticos** — `+=` e `-=` para gerenciar recursos (vida, mana)
- **Múltiplos atributos** — gerenciamento de mais de um recurso por objeto
