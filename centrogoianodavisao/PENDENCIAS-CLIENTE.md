# Centro Goiano da Visão — Pendências para publicação

**Data:** 29/11/2026
**Site:** https://centrogoianodavisao.com.br/

Precisamos das informações e decisões abaixo para publicar as atualizações e melhorar a presença da clínica no Google e nos assistentes de inteligência artificial.

## 1. Prioridade alta: publicidade médica

Referência: [Resolução CFM nº 2.336/2023](https://sistemas.cfm.org.br/normas/arquivos/resolucoes/BR/2023/2336_2023.pdf). Os pontos abaixo vêm da análise da página publicada e não substituem orientação jurídica. Recomendamos validá-los com o Diretor Técnico-Médico e, em caso de dúvida, com a Codame do CRM-GO.

- [ ] **Registro da clínica (art. 5º):** informar o número de cadastro ou registro da clínica no CRM-GO. Não o encontramos na página inicial.
- [ ] **Diretor Técnico-Médico (art. 5º):** informar nome, CRM e, quando exigível, especialidade com RQE. Esses dados devem constar em local visível.
- [ ] **Identificação de cada médico (art. 4º):** a página mostra os números de CRM e RQE, mas sem a palavra "Médico(a)" e sem o nome da especialidade junto ao RQE.
- [ ] **Especialidade dos RQE:** confirmar que os oito RQE publicados são de Oftalmologia. Se algum não for, indicar a especialidade correta.
- [ ] **Dra. Anne Moura Almeida:** a página não mostra RQE, mas lista áreas de atuação (córnea, catarata e cirurgia refrativa).
  - Se houver RQE, enviar o número.
  - Se não houver, revisar essa apresentação: o art. 11, I, veda ao médico não especialista divulgar que trata de órgãos ou doenças específicas, e o art. 13 define como divulgar a qualificação, inclusive pós-graduação seguida de "NÃO ESPECIALISTA".

## 2. Decisão: uso do conteúdo por inteligência artificial

O arquivo `robots.txt` define o que cada robô pode fazer. Escolher uma opção:

| Opção | Busca e respostas de IA | Treinamento de modelos | Observação |
|---|---|---|---|
| **A** (arquivo novo) | Permitidas | Permitido | Maior abertura para os assistentes de IA. |
| **B** (publicado hoje) | Permitidas, exceto a fundamentação de respostas no app Gemini | Bloqueado para os robôs listados | O bloqueio de `Google-Extended` também impede essa fundamentação no Gemini. |
| **C** (intermediária) | Permitidas | Bloqueado, exceto `Google-Extended` | Mantém o Gemini, mas autoriza o Google a usar o conteúdo também no treinamento do Gemini. |

- [ ] Opção escolhida: ______

Referência: [rastreadores do Google](https://developers.google.com/crawling/docs/crawlers-fetchers/google-common-crawlers).

## 3. Informações a confirmar

- [ ] **Cirurgias:** são realizadas pelos médicos da clínica em outro hospital, ou apenas indicadas por eles? A página e o arquivo `llms.txt` publicado descrevem isso de formas diferentes.
- [ ] **Hospital das cirurgias:** o nome pode ser divulgado? Qual é?
- [ ] **Data de fundação:** confirmar 15/04/2026, que hoje aparece somente nos dados estruturados.
- [ ] **Localização exata:** enviar o link da ficha da clínica no Google Maps, para incluirmos as coordenadas.
- [ ] **Convênios:** informar a situação atual e avisar a cada novo credenciamento.

## 4. Acessos necessários

Conceder acesso de usuário ou administrador, sem enviar senhas:

- [ ] Perfil da Empresa no Google
- [ ] Google Search Console
- [ ] Google Analytics 4
- [ ] Bing Webmaster Tools e Bing Places, se existirem
- [ ] Apple Business, se existir
- [ ] Código do site ou contato de quem faz a manutenção

## 5. Perfil da Empresa no Google

- [ ] Usar o nome real da clínica, sem palavras-chave adicionais.
- [ ] Escolher a categoria mais específica disponível.
- [ ] Cadastrar o horário: segunda a sexta-feira, das 8h às 18h.
- [ ] Adicionar o link de agendamento e o [WhatsApp como opção de conversa](https://support.google.com/business/answer/15013580), se disponível para o perfil.
- [ ] Publicar fotos reais e atualizadas da clínica.
- [ ] Antes de criar perfis individuais de médicos, conferir as [diretrizes de representação](https://support.google.com/business/answer/3038177).
- [ ] Convidar os pacientes a avaliar, [seguindo a política do Google](https://support.google.com/contributionpolicy/answer/7400114): sem recompensas, sem selecionar apenas quem está satisfeito, sem pressionar no consultório e sem pedir conteúdo específico, como o nome de um profissional.

## 6. Ajustes no site (para o desenvolvedor)

- [ ] **Título principal:** acrescentar espaços entre os elementos `<span>`. Hoje o texto sem formatação fica "Cuidado coma sua visão,no centro de Goiânia".
- [ ] Publicar os arquivos atualizados: `robots.txt`, `llms.txt`, `llms-full.txt`, `site.webmanifest` e os dados estruturados da página inicial.
- [ ] Criar páginas próprias para catarata, retina, glaucoma, urgências, exames e cada médico, com texto original revisado por médico e sem promessa de resultado.
- [ ] Registrar como eventos principais no Google Analytics 4 os cliques no WhatsApp e no telefone, respeitando o consentimento de cookies.
- [ ] Após a publicação, enviar o sitemap no Search Console e confirmar que o site está [incluído nos recursos de IA generativa](https://support.google.com/webmasters/answer/16908024).

Nenhuma dessas ações garante posição no Google ou recomendação por assistentes de inteligência artificial.
