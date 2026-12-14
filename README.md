# 💅 Julia Ramos Nail Designer (projeto de exemplo)

Site e sistema de agendamento online para uma manicure/nail designer
(@nail.juliaramos), com **agenda ao vivo** e painel de atendimento.
Reaproveita o motor de agendamento criado para o projeto
[Barbearia Navalha Fina](../barbearia), adaptado para um único profissional.

> ⚠️ **Isto é um exemplo/demonstração**, feito para mostrar a ela o que é
> possível antes de confirmar os dados reais. Preços, duração dos serviços,
> horário de funcionamento e o texto "Sobre" ainda são **placeholders**.
> As fotos e vídeos da galeria são reais (usados com autorização dela).

## ✨ Funcionalidades

- **Agenda ao vivo**: mostra se ela está atendendo, livre, ou quando é o
  próximo horário livre, atualizando sozinha a cada 30 segundos.
- **Agendamento em 5 passos**: serviço → dia → horário → dados do cliente
  (sem precisar criar conta — só nome e WhatsApp).
- **Sem horário duplicado**: trava a linha do profissional no banco de dados
  ao confirmar, para dois clientes nunca ficarem com o mesmo horário.
- **Proteção contra spam/robôs** no formulário de agendar.
- **Galeria de fotos** e uma seção de **vídeos** (reels) dos trabalhos dela.
- **Painel de atendimento**: login, agenda do dia, marcar atendido/cancelado,
  troca de senha.
- **Mobile first**, com paleta de cores baseada na identidade visual dela
  (dourado/bronze sobre creme).

## 🛠️ Tecnologias

PHP (PDO + *prepared statements*), MySQL/MariaDB, HTML/CSS/JS puros, API
própria em JSON consumida via `fetch`. Mesma base técnica do projeto da
barbearia.

## ▶️ Como rodar localmente

Pré-requisitos: [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP 8+).

1. Copie esta pasta para `htdocs/julia-nails` do seu XAMPP.
2. Copie `includes/config.sample.php` para `includes/config.php`.
3. No phpMyAdmin, importe `database.sql` e `database-seguranca.sql`.
4. Ligue Apache e MySQL no painel do XAMPP.
5. Acesse `http://localhost/julia-nails/`.

Login padrão do painel: `julia` / `barbearia123` — **trocar antes de usar de
verdade**.

## 📌 Antes de publicar de verdade

- Confirmar com ela: serviços/preços/duração reais, horário de funcionamento,
  telefone/WhatsApp de contato.
- Atualizar `database.sql` (ou editar direto o banco) com esses dados.
- Trocar a senha padrão do painel.

## 📁 Estrutura

Igual à do projeto da barbearia (ver o README de lá), com `barbeiro`
renomeado para `profissional` em todo o código, e uma pasta `video/` a mais
(reels dela usados na seção "Veja no vídeo").
