<?php
// This file is part of Moodle - http://moodle.org/.
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Portuguese language strings for block_aipromptgen.
 *
 * @package    block_aipromptgen
 * @category   string
 * @copyright  2025 AI4Teachers
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['activity:create'] = 'Criar atividade';
$string['activity:created'] = 'Criada, oculta dos alunos:';
$string['activity:failed'] = 'Não foi possível criar a atividade: {$a}';
$string['activity:name'] = 'Nome da atividade';
$string['activity:section'] = 'Secção';
$string['activity:type'] = 'Tipo de atividade';
$string['activity:type_label'] = 'Etiqueta';
$string['activity:type_page'] = 'Página';
$string['aipromptgen:addinstance'] = 'Adicionar um novo bloco Gerador de Prompts de IA';
$string['aipromptgen:manage'] = 'Usar o bloco Gerador de Prompts de IA no curso';
$string['aipromptgen:myaddinstance'] = 'Adicionar o bloco Gerador de Prompts de IA ao Painel';
$string['audience:advanced'] = 'Avançado';
$string['audience:beginners'] = 'Iniciantes';
$string['audience:intermediate'] = 'Intermédio';
$string['audience:mixed'] = 'Nível misto';
$string['audience:professional'] = 'Profissional';
$string['audience:specialneeds'] = 'Necessidades especiais';
$string['cachedef_ratelimit'] = 'Número de pedidos de IA por utilizador na hora atual (limite de pedidos)';
$string['classtype:assessment'] = 'Avaliação/Teste';
$string['classtype:blended'] = 'Misto (b-learning)';
$string['classtype:discussion'] = 'Discussão';
$string['classtype:fieldtrip'] = 'Visita de estudo';
$string['classtype:groupwork'] = 'Trabalho em grupo';
$string['classtype:lab'] = 'Laboratório/Prática';
$string['classtype:lecture'] = 'Aula expositiva';
$string['classtype:online'] = 'Online/Virtual';
$string['classtype:project'] = 'Baseada em projetos';
$string['classtype:review'] = 'Revisão/Recapitulação';
$string['classtype:seminar'] = 'Seminário';
$string['classtype:workshop'] = 'Workshop';
$string['error_access'] = 'Erro de acesso: {$a}';
$string['error_activity_empty'] = 'A atividade precisa de um nome e de algum conteúdo.';
$string['error_activity_type'] = 'Este tipo de atividade não pode ser criado, ou não tem permissão para o adicionar.';
$string['error_api'] = 'Erro do serviço de IA: {$a}';
$string['error_connection'] = 'Não foi possível ligar ao serviço de IA: {$a}';
$string['error_coreai_disabled'] = 'As ferramentas de IA estão desativadas neste curso.';
$string['error_coreai_policy'] = 'Aceite primeiro a política de utilização do Moodle AI: abra outra ferramenta de IA do Moodle (por exemplo o assistente de IA num curso), aceite a política e tente novamente.';
$string['error_noapikey'] = 'A chave de API da OpenAI não está configurada nas definições.';
$string['error_noclaudeapikey'] = 'A chave de API do Claude não está configurada nas definições.';
$string['error_nocoreai'] = 'O Moodle AI não está disponível. Configure um fornecedor de IA em Administração do site > Plugins > IA (Moodle 4.5 ou superior).';
$string['error_nocourseid'] = 'O parâmetro obrigatório "courseid" está em falta ou é inválido.';
$string['error_nocustom_endpoint'] = 'O endpoint de API personalizado não está configurado nas definições.';
$string['error_nodeepseek_apikey'] = 'A chave de API do DeepSeek não está configurada nas definições.';
$string['error_noendpoint'] = 'O endpoint do Ollama não está configurado nas definições.';
$string['error_nogeminiapikey'] = 'A chave de API do Gemini não está configurada nas definições.';
$string['error_ratelimit'] = 'Excedeu o número máximo de pedidos de IA permitidos por hora. Tente novamente mais tarde.';
$string['error_unknownprovider'] = 'Fornecedor de IA desconhecido: {$a}';
$string['error_unknownresponse'] = 'Resposta inesperada do serviço de IA: {$a}';
$string['form:agerangelabel'] = 'Idade/série dos alunos';
$string['form:audience'] = 'Público (para professores ou para alunos)';
$string['form:audiencebrowse'] = 'Procurar públicos';
$string['form:backtocourse'] = 'Voltar ao curso';
$string['form:class_typelabel'] = 'Tipo de aula';
$string['form:classtypebrowse'] = 'Procurar tipos de aula';
$string['form:copied'] = 'Copiado!';
$string['form:copy'] = 'Copiar para a área de transferência';
$string['form:course'] = 'Curso';
$string['form:custom_prompt'] = 'Prompt personalizado';
$string['form:download'] = 'Baixar .txt';
$string['form:includeimages'] = 'Incluir imagens geradas pelo DALL-E';
$string['form:language'] = 'Idioma do prompt';
$string['form:languagebrowse'] = 'Procurar idiomas';
$string['form:lessonbrowse'] = 'Procurar…';
$string['form:lessoncount'] = 'Número de aulas';
$string['form:lessonduration'] = 'Duração da aula (minutos)';
$string['form:lessonlabel'] = 'Título da lição';
$string['form:outcomesbrowse'] = 'Procurar competências/resultados';
$string['form:outcomeslabel'] = 'Resultados / objetivos';
$string['form:provider'] = 'Provedor';
$string['form:purpose'] = 'Finalidade do prompt (ex.: plano de aula, quiz, rubrica)';
$string['form:reset'] = 'Limpar prompt guardado';
$string['form:response'] = 'Resposta da IA';
$string['form:result'] = 'Prompt de IA gerado';
$string['form:sendtoai'] = 'Enviar para IA';
$string['form:sendtochatgpt'] = 'Enviar para ChatGPT';
$string['form:subjectlabel'] = 'Disciplina';
$string['form:submit'] = 'Gerar prompt';
$string['form:templates_hint'] = 'Modelos predefinidos — os campos são opcionais.';
$string['form:templates_label'] = 'Modelos rápidos';
$string['form:topicbrowse'] = 'Procurar seções do curso';
$string['form:topiclabel'] = 'Tema de ensino (área)';
$string['help:agerange'] = 'Digite uma idade ou série, ou clique em Procurar para escolher idade exata ou intervalo';
$string['help:audience'] = 'Digite um público ou clique em Procurar para selecionar';
$string['help:classtype'] = 'Digite um tipo de aula ou clique em Procurar para escolher da lista';
$string['help:language'] = 'Digite um idioma ou clique em Procurar para selecionar dos idiomas instalados';
$string['help:lesson'] = 'Digite um título de lição ou clique em Procurar para escolher uma seção/atividade';
$string['help:lessonbrowse'] = 'Procurar seções e atividades';
$string['help:outcomes'] = 'Liste resultados/objetivos (um ou mais)';
$string['help:outcomesbrowse'] = 'Procurar competências/resultados';
$string['help:purpose'] = 'Digite uma finalidade ou clique em Procurar para escolher da lista';
$string['help:subjectchange'] = 'Altere o nome da disciplina se necessário';
$string['help:topic'] = 'Digite um tema ou clique em Procurar para escolher das seções do curso';
$string['label:agerange'] = 'Idade/série dos alunos';
$string['label:audience'] = 'Público';
$string['label:classtype'] = 'Tipo de aula';
$string['label:language'] = 'Idioma';
$string['label:lesson'] = 'Título da lição';
$string['label:lessoncount'] = 'Número de aulas';
$string['label:lessonduration'] = 'Duração da aula';
$string['label:outcomes'] = 'Resultados';
$string['label:purpose'] = 'Finalidade';
$string['label:subject'] = 'Disciplina';
$string['label:topic'] = 'Tema de ensino (área)';
$string['lang:bs'] = 'Bósnio';
$string['lang:de'] = 'Alemão';
$string['lang:en'] = 'Inglês';
$string['lang:es'] = 'Espanhol';
$string['lang:fr'] = 'Francês';
$string['lang:hr'] = 'Croata';
$string['lang:it'] = 'Italiano';
$string['lang:ja'] = 'Japonês';
$string['lang:nl'] = 'Neerlandês';
$string['lang:pl'] = 'Polaco';
$string['lang:pt'] = 'Português';
$string['lang:ru'] = 'Russo';
$string['lang:sk'] = 'Eslovaco';
$string['lang:sr'] = 'Sérvio';
$string['lang:sr_cr'] = 'Sérvio (cirílico)';
$string['lang:sr_lt'] = 'Sérvio (latim)';
$string['lang:zh'] = 'Chinês';
$string['notallowed'] = 'Esta ferramenta está disponível apenas para professores e gestores neste curso.';
$string['openpromptbuilder'] = 'Abrir Gerador de Prompts de IA';
$string['option:lessonplan'] = 'Plano de aula';
$string['option:quiz'] = 'Perguntas de quiz';
$string['option:rubric'] = 'Rubrica de avaliação';
$string['option:student'] = 'Para alunos';
$string['option:teacher'] = 'Para professores';
$string['option:worksheet'] = 'Ficha de atividades';
$string['placeholder:agerange'] = 'ex.: 15 ou 10–12';
$string['pluginname'] = 'Ferramentas de IA para professores – gerador de prompts';
$string['privacy:metadata'] = 'O bloco Gerador de Prompts de IA não armazena dados pessoais.';
$string['privacy:metadata:claude'] = 'Os prompts são enviados à Anthropic (Claude) quando um professor escolhe este fornecedor.';
$string['privacy:metadata:coreai'] = 'Os prompts são passados ao subsistema Moodle AI, que os envia ao fornecedor de IA configurado pelo administrador.';
$string['privacy:metadata:custom'] = 'Os prompts são enviados ao serviço compatível com a OpenAI configurado pelo administrador quando um professor escolhe este fornecedor.';
$string['privacy:metadata:deepseek'] = 'Os prompts são enviados ao DeepSeek quando um professor escolhe este fornecedor.';
$string['privacy:metadata:gemini'] = 'Os prompts são enviados à Google (Gemini) quando um professor escolhe este fornecedor.';
$string['privacy:metadata:ollama'] = 'Os prompts são enviados ao servidor Ollama configurado pelo administrador quando um professor escolhe este fornecedor.';
$string['privacy:metadata:openai'] = 'Os prompts são enviados à OpenAI quando um professor escolhe este fornecedor.';
$string['privacy:metadata:prompt'] = 'O prompt que o professor cria e envia. Pode conter nomes do curso, tema, aula e resultados, bem como qualquer texto que o professor acrescente. Não são enviados identificadores de utilizadores.';
$string['prompt:instructions'] = 'Gere a saída totalmente no idioma especificado. Garanta que o conteúdo seja apropriado para a idade/série indicada, corresponda ao currículo local quando aplicável e apoie diretamente os objetivos informados. Estruture a saída de forma clara, usando títulos, subtítulos e listas quando apropriado.';
$string['prompt:prefix'] = 'Você é um especialista em design instrucional ajudando um professor no curso do Moodle {$a->course}.';
$string['provider:coreai'] = 'Moodle AI';
$string['provider:custom'] = 'API personalizada';
$string['provider:notconfigured'] = '{$a} (não configurado)';
$string['purpose:activity'] = 'Conceção de atividade';
$string['purpose:explanation'] = 'Explicação';
$string['purpose:lessonplan'] = 'Plano de aula';
$string['purpose:project'] = 'Esboço de projeto';
$string['purpose:quiz'] = 'Teste/Avaliação';
$string['purpose:rubric'] = 'Rubrica';
$string['purpose:summary'] = 'Resumo';
$string['purpose:syllabus'] = 'Programa da disciplina';
$string['setting:apikey'] = 'Chave de API OpenAI';
$string['setting:apikey_desc'] = 'Chave de API para a OpenAI. Armazenada na configuração do Moodle.';
$string['setting:claude_apikey'] = 'Chave de API Claude';
$string['setting:claude_apikey_desc'] = 'Chave de API para Anthropic Claude. Guardada na configuração do Moodle.';
$string['setting:claude_model'] = 'Modelo Claude';
$string['setting:claude_model_desc'] = 'Modelo a usar ao enviar o prompt para o Claude (ex: claude-3-5-sonnet-latest).';
$string['setting:custom_apikey'] = 'Chave de API personalizada (opcional)';
$string['setting:custom_apikey_desc'] = 'Chave de API para o endpoint personalizado. Deixe vazio se não for necessária.';
$string['setting:custom_endpoint'] = 'Endpoint de API personalizado';
$string['setting:custom_endpoint_desc'] = 'URL completa de um endpoint personalizado compatível com OpenAI (ex.: http://localhost:1234/v1/chat/completions).';
$string['setting:custom_model'] = 'Modelo de API personalizado';
$string['setting:custom_model_desc'] = 'Nome do modelo a ser enviado para o endpoint personalizado.';
$string['setting:deepseek_apikey'] = 'Chave de API DeepSeek';
$string['setting:deepseek_apikey_desc'] = 'Chave de API para DeepSeek. Obtenha em https://platform.deepseek.com/';
$string['setting:deepseek_model'] = 'Modelo DeepSeek';
$string['setting:deepseek_model_desc'] = 'Modelo a ser usado para DeepSeek (ex.: deepseek-chat, deepseek-reasoner).';
$string['setting:gemini_apikey'] = 'Chave de API Gemini';
$string['setting:gemini_apikey_desc'] = 'Chave de API para Google Gemini. Guardada na configuração do Moodle.';
$string['setting:gemini_model'] = 'Modelo Gemini';
$string['setting:gemini_model_desc'] = 'Modelo a usar ao enviar o prompt para o Gemini (ex: gemini-1.5-flash).';
$string['setting:max_tokens'] = 'Tokens máximos';
$string['setting:max_tokens_desc'] = 'Número máximo de tokens (palavras/caracteres) na resposta da IA. Padrão: 1024. Valores mais altos permitem respostas mais longas, mas custam mais. Nota: para Gemini, isso controla maxOutputTokens; para Ollama, controla num_predict.';
$string['setting:model'] = 'Modelo OpenAI';
$string['setting:model_desc'] = 'Modelo de chat a usar ao enviar o prompt para o ChatGPT.';
$string['setting:ollama_endpoint'] = 'Endpoint do Ollama';
$string['setting:ollama_endpoint_desc'] = 'URL base do servidor Ollama local (ex. http://localhost:11434).';
$string['setting:ollama_model'] = 'Modelo Ollama';
$string['setting:ollama_model_desc'] = 'Nome do modelo local carregado no Ollama (ex. llama3, mistral, codellama).';
$string['setting:ollama_num_predict'] = 'Ollama tokens máximos (num_predict)';
$string['setting:ollama_num_predict_desc'] = 'Número máximo de tokens a gerar (opção num_predict). Reduza para respostas mais rápidas.';
$string['setting:ollama_schema'] = 'Esquema de saída estruturada Ollama';
$string['setting:ollama_schema_desc'] = 'JSON Schema opcional para restringir respostas do Ollama (deixe vazio para texto livre).';
$string['setting:ollama_timeout'] = 'Tempo limite da requisição Ollama (segundos)';
$string['setting:ollama_timeout_desc'] = 'Tempo máximo de espera pela resposta do Ollama. Aumente para saídas grandes.';
$string['setting:rate_limit'] = 'Limite de pedidos (por hora)';
$string['setting:rate_limit_desc'] = 'Número de pedidos de IA permitidos por utilizador por hora. Defina 0 para desativar o limite. Predefinição: 50.';
$string['setting:system_prompt'] = 'Prompt do sistema';
$string['setting:system_prompt_desc'] = 'Instrução personalizada enviada à IA antes de cada pedido (aplica-se a todos os fornecedores). Deixe vazio para usar a predefinição incorporada: "You are a helpful assistant." Aumente para respostas longas.';
$string['setting:temperature'] = 'Temperatura';
$string['setting:temperature_desc'] = 'Controla a aleatoriedade das respostas da IA (0,0 = determinista, 2,0 = muito criativo). Predefinição: 0,7. Não é enviada ao Claude nem aos modelos GPT-5/série o, que aceitam apenas o valor predefinido.';
$string['setting:templates'] = 'Modelos predefinidos (JSON)';
$string['setting:templates_export'] = 'Transferir os modelos em uso como JSON (edite-os e cole o resultado acima)';
$string['setting:templates_invalid'] = 'Os modelos têm de ser um array JSON de objetos com "title" e "prompt", por exemplo [{"title": "Glossary", "prompt": "..."}]. Problema: {$a}';
$string['status_connecting'] = 'A ligar...';
$string['status_done'] = 'Concluído';
$string['status_error'] = 'Erro';
$string['status_error_occurred'] = 'Ocorreu um erro';
$string['status_finished'] = 'Terminado';
$string['status_receiving'] = 'A receber...';
$string['status_started'] = 'Iniciado';
$string['status_streaming'] = 'A transmitir...';
$string['status_timeout'] = 'Tempo esgotado (incompleto)';
$string['template_bloom_title'] = 'Perguntas da Taxonomia de Bloom';
$string['template_differentiation_title'] = 'Atividades diferenciadas';
$string['template_formative_title'] = 'Verificação formativa';
$string['template_homework_title'] = 'Trabalhos de casa';
$string['template_lessonplan_title'] = 'Rascunho de plano de aula';
$string['template_project_title'] = 'Descrição do projeto';
$string['template_rubric_title'] = 'Rubrica de avaliação';
$string['template_socratic_title'] = 'Tutor socrático';
$string['template_summary_title'] = 'Resumo executivo';
$string['tooltip:editprompt'] = 'Edite o prompt gerado antes de enviar';
$string['tooltip:provider_not_configured'] = 'Nenhum provedor de IA configurado.';
$string['view:html'] = 'HTML';
$string['view:htmlcode'] = 'CÓDIGO HTML';
$string['view:raw'] = 'RAW';
$string['view:text'] = 'TEXTO';
