# Projeto: Julia Ramos Nail Designer (EXEMPLO, em avaliação)

## Contexto
- Projeto **separado** do `C:\xampp\htdocs\barbearia` (a prima do dono só faz manicure,
  não se encaixa como "mais um barbeiro" lá).
- Reaproveita o **motor de agenda** da barbearia (horários livres, trava contra horário
  duplicado, login, painel), renomeado de "barbeiro" para "profissional".
- Profissional: **Julia Ramos**, @nail.juliaramos (Instagram), São Vicente – SP.
- Site: `http://localhost/julia-nails/` (Apache + MySQL do XAMPP ligados).
- Banco: `julia_nails` (ver `database.sql`).

## ⚠️ Isto é um EXEMPLO — o que ainda é placeholder
Tudo isto foi preenchido com dados inventados só para ter algo de concreto para
mostrar à Julia. **Nada disso deve ser usado de verdade sem ela confirmar:**
- **Serviços, durações e preços** (Manicure, Pedicure, etc. — inventados).
- **Horário de funcionamento** (terça a sábado, 9h–19h — inventado).
- **Textos "Sobre"**.
- **Login do painel:** usuário `julia`, senha `barbearia123` (mesma senha de teste
  da barbearia — trocar antes de qualquer uso real, em "Trocar senha" no painel).

## Fotos da galeria (2026-12-14)
O dono do projeto confirmou que a Julia autorizou o uso das fotos.
- Primeira versão: 4 fotos recortadas de um print da grade do Instagram (baixa
  qualidade, por serem miniaturas). Depois substituídas.
- **Versão atual:** o dono enviou fotos individuais em alta qualidade (abertas
  direto no Instagram, não a grade). Em uso em `img/`: `nude.jpg` (glitter dourado),
  `perolado.jpg` (branco perolado), `lilas.jpg`, `vinho.jpg`, `preto-dourado.jpg`
  (nail art). As fotos antigas (`francesinha.jpg`, `cromado.jpg`) foram apagadas.
- Crédito "@nail.juliaramos" no rodapé, linkando para o Instagram dela.
- Ele também enviou 3 vídeos (reels, baixados via SaveInta.com), confirmados como
  MP4 genuínos (cabeçalho `ftypisom` conferido). Estão em uso na seção **"Veja no
  vídeo"** (`#videos`, entre a galeria e o contato): `video/reel1.mp4`, `reel2.mp4`,
  `reel3.mp4`, em formato vertical (estilo reels), com controles do navegador, mudos
  por padrão. Testado: reprodução funciona no celular.

## Antes de publicar ou usar de verdade
1. Confirmar com a Julia: serviços/preços/duração, horários, onde atende, telefone
   de contato (hoje o site só tem o link do Instagram).
2. Atualizar `database.sql` com os dados reais e reimportar (ou dar `UPDATE` direto
   nas tabelas `servicos` e `profissionais`).
3. Trocar o horário em `includes/config.php` (`HORARIO_FUNCIONAMENTO`).
4. Revisar os textos marcados com ⚠️ (as fotos já estão em boa qualidade).
5. Trocar a senha do painel.
6. Só depois disso, publicar (mesmo processo do `PASSOS-PUBLICAR.md` da barbearia,
   adaptando para este projeto).

## Estrutura (igual à da barbearia, nomes adaptados)
- `index.html`, `agendar.html`, `css/style.css` (paleta rosa/dourado-rosé/creme).
- `js/status.js` — versão simplificada do "ao vivo" para 1 profissional só.
- `video/` — 3 reels dela (MP4), usados na seção "Veja no vídeo".
- `includes/`, `api/`, `painel/` — mesma lógica da barbearia, com `barbeiro` renomeado
  para `profissional` em todo o código (tabelas, funções, variáveis).
- `database-seguranca.sql` — cria a tabela `tentativas_agendamento` (anti-spam).

## Progresso
- 2026-12-14: **anti-spam no agendamento**, trazido da barbearia (mesma lógica): campo-
  armadilha invisível, tempo mínimo de 1,5s entre carregar a página e enviar, e limite
  de 8 tentativas por IP a cada 10 minutos. Testado via curl — os 3 bloqueios funcionam
  igual aos da barbearia.
- 2026-12-14: projeto criado a partir do motor da barbearia, com dados de exemplo.
  Testado via curl (dados, status, horários, agendar, conflito, bloqueio de `includes/`
  e `.sql`, login do painel) e visualmente no celular. Tudo funcionando.
- 2026-12-14: paleta refinada a partir das cores reais do logo dela (dourado/bronze
  sobre creme, visto no print do Instagram que o dono me mostrou) e fundo "mármore com
  veios dourados" na galeria, feito só com gradientes de CSS — **nenhuma foto foi
  copiada do Instagram**, porque ainda não há autorização confirmada da Julia (ver
  aviso abaixo). Adicionada uma fileira de bolinhas com os tons de esmalte vistos no
  perfil (nude, vinho, azul cromado), como toque decorativo.

## Próximos passos
- [ ] Mostrar para a Julia e coletar as informações reais (ver lista acima)
- [ ] Trocar textos/fotos/preços/horários pelos reais
- [ ] Publicar (gratuito para teste, igual ao plano da barbearia)
