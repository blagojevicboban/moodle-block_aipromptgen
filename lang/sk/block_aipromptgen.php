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
 * Slovak language strings for block_aipromptgen.
 *
 * @package    block_aipromptgen
 * @category   string
 * @copyright  2025 AI4Teachers
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['activity:create'] = 'Vytvoriť aktivitu';
$string['activity:created'] = 'Vytvorené, skryté pred študentmi:';
$string['activity:failed'] = 'Aktivitu sa nepodarilo vytvoriť: {$a}';
$string['activity:name'] = 'Názov aktivity';
$string['activity:section'] = 'Sekcia';
$string['activity:type'] = 'Typ aktivity';
$string['activity:type_label'] = 'Popisok';
$string['activity:type_page'] = 'Stránka';
$string['aipromptgen:addinstance'] = 'Pridať nový blok Generátor AI promptov';
$string['aipromptgen:manage'] = 'Použiť blok Generátor AI promptov v kurze';
$string['aipromptgen:myaddinstance'] = 'Pridať blok Generátor AI promptov na nástenku';
$string['audience:advanced'] = 'Pokročilí';
$string['audience:beginners'] = 'Začiatočníci';
$string['audience:intermediate'] = 'Mierne pokročilí';
$string['audience:mixed'] = 'Zmiešaná úroveň';
$string['audience:professional'] = 'Profesionáli';
$string['audience:specialneeds'] = 'Špeciálne potreby';
$string['cachedef_ratelimit'] = 'Počet požiadaviek na AI na používateľa v aktuálnej hodine (limit požiadaviek)';
$string['classtype:assessment'] = 'Skúška/Test';
$string['classtype:blended'] = 'Zmiešané (blended)';
$string['classtype:discussion'] = 'Diskusia';
$string['classtype:fieldtrip'] = 'Exkurzia';
$string['classtype:groupwork'] = 'Skupinová práca';
$string['classtype:lab'] = 'Laboratórna/praktická';
$string['classtype:lecture'] = 'Výklad';
$string['classtype:online'] = 'Online/Virtuálne';
$string['classtype:project'] = 'Projektová';
$string['classtype:review'] = 'Opakovanie/Revizia';
$string['classtype:seminar'] = 'Seminár';
$string['classtype:workshop'] = 'Workshop';
$string['error_access'] = 'Chyba prístupu: {$a}';
$string['error_activity_empty'] = 'Aktivita potrebuje názov a nejaký obsah.';
$string['error_activity_type'] = 'Tento typ aktivity nemožno vytvoriť alebo nemáte oprávnenie ju pridať.';
$string['error_api'] = 'Chyba služby AI: {$a}';
$string['error_connection'] = 'Nepodarilo sa pripojiť k službe AI: {$a}';
$string['error_coreai_disabled'] = 'Nástroje AI sú v tomto kurze vypnuté.';
$string['error_coreai_policy'] = 'Najprv prijmite zásady používania Moodle AI: otvorte iný nástroj Moodle AI (napríklad asistenta AI v kurze), prijmite zásady a skúste to znova.';
$string['error_noapikey'] = 'Kľúč API OpenAI nie je nastavený v nastaveniach.';
$string['error_noclaudeapikey'] = 'Kľúč API Claude nie je nastavený v nastaveniach.';
$string['error_nocoreai'] = 'Moodle AI nie je dostupné. Nastavte poskytovateľa AI v časti Správa stránky > Pluginy > AI (Moodle 4.5 alebo novší).';
$string['error_nocourseid'] = 'Povinný parameter "courseid" chýba alebo je neplatný.';
$string['error_nocustom_endpoint'] = 'Vlastný koncový bod API nie je nastavený v nastaveniach.';
$string['error_nodeepseek_apikey'] = 'Kľúč API DeepSeek nie je nastavený v nastaveniach.';
$string['error_noendpoint'] = 'Koncový bod Ollama nie je nastavený v nastaveniach.';
$string['error_nogeminiapikey'] = 'Kľúč API Gemini nie je nastavený v nastaveniach.';
$string['error_ratelimit'] = 'Prekročili ste maximálny počet požiadaviek na AI povolených za hodinu. Skúste to znova neskôr.';
$string['error_unknownprovider'] = 'Neznámy poskytovateľ AI: {$a}';
$string['error_unknownresponse'] = 'Neočakávaná odpoveď od služby AI: {$a}';
$string['form:agerangelabel'] = 'Vek/ročník žiakov';
$string['form:audience'] = 'Publikum (pre učiteľa alebo pre žiaka)';
$string['form:audiencebrowse'] = 'Prehľadávať publikum';
$string['form:backtocourse'] = 'Späť do kurzu';
$string['form:class_typelabel'] = 'Typ hodiny';
$string['form:classtypebrowse'] = 'Prehľadávať typy hodín';
$string['form:copied'] = 'Skopírované!';
$string['form:copy'] = 'Kopírovať do schránky';
$string['form:course'] = 'Kurz';
$string['form:custom_prompt'] = 'Vlastný prompt';
$string['form:download'] = 'Stiahnuť .txt';
$string['form:includeimages'] = 'Zahrnúť obrázky vytvorené pomocou DALL-E';
$string['form:language'] = 'Jazyk promptu';
$string['form:languagebrowse'] = 'Prehľadávať jazyky';
$string['form:lessonbrowse'] = 'Prehľadávať…';
$string['form:lessoncount'] = 'Počet hodín';
$string['form:lessonduration'] = 'Trvanie hodiny (minúty)';
$string['form:lessonlabel'] = 'Názov lekcie';
$string['form:outcomesbrowse'] = 'Prehliadať kompetencie/výstupy';
$string['form:outcomeslabel'] = 'Výstupy / ciele';
$string['form:provider'] = 'Poskytovateľ';
$string['form:purpose'] = 'Účel promptu (napr. príprava, test, rubrika)';
$string['form:reset'] = 'Vymazať uložený prompt';
$string['form:response'] = 'Odpoveď AI';
$string['form:result'] = 'Vygenerovaný AI prompt';
$string['form:sendtoai'] = 'Odoslať do AI';
$string['form:sendtochatgpt'] = 'Odoslať do ChatGPT';
$string['form:subjectlabel'] = 'Predmet';
$string['form:submit'] = 'Vygenerovať prompt';
$string['form:templates_hint'] = 'Preddefinované šablóny — polia sú voliteľné.';
$string['form:templates_label'] = 'Rýchle šablóny';
$string['form:topicbrowse'] = 'Prehľadávať…';
$string['form:topiclabel'] = 'Vyučovacia téma (oblasť)';
$string['help:agerange'] = 'Zadajte vek alebo ročník, alebo kliknite na Prehľadávať pre výber presného veku alebo intervalu';
$string['help:audience'] = 'Zadajte publikum alebo kliknite na Prehľadávať pre výber';
$string['help:classtype'] = 'Zadajte typ hodiny alebo kliknite na Prehľadávať pre výber zo zoznamu';
$string['help:language'] = 'Zadajte jazyk alebo kliknite na Prehľadávať pre výber z nainštalovaných jazykov';
$string['help:lesson'] = 'Zadajte názov lekcie alebo kliknite na Prehľadávať pre výber sekcie/aktivity';
$string['help:lessonbrowse'] = 'Prehľadávať sekcie a aktivity';
$string['help:outcomes'] = 'Uveďte výstupy/ciele (jeden alebo viac)';
$string['help:outcomesbrowse'] = 'Prehliadať kompetencie/výstupy';
$string['help:purpose'] = 'Zadajte účel alebo kliknite na Prehľadávať pre výber zo zoznamu';
$string['help:subjectchange'] = 'Zmeňte názov predmetu ak je to potrebné';
$string['help:topic'] = 'Zadajte tému alebo kliknite na Prehľadávať pre výber zo sekcií kurzu';
$string['label:agerange'] = 'Vek/ročník žiakov';
$string['label:audience'] = 'Publikum';
$string['label:classtype'] = 'Typ hodiny';
$string['label:language'] = 'Jazyk';
$string['label:lesson'] = 'Názov lekcie';
$string['label:lessoncount'] = 'Počet hodín';
$string['label:lessonduration'] = 'Trvanie hodiny';
$string['label:outcomes'] = 'Výstupy';
$string['label:purpose'] = 'Účel';
$string['label:subject'] = 'Predmet';
$string['label:topic'] = 'Vyučovacia téma (oblasť)';
$string['lang:bs'] = 'Bosniansky';
$string['lang:de'] = 'Nemecký';
$string['lang:en'] = 'Angličtina';
$string['lang:es'] = 'Španielsky';
$string['lang:fr'] = 'Francúzsky';
$string['lang:hr'] = 'Chorvátsky';
$string['lang:it'] = 'Taliansky';
$string['lang:ja'] = 'Japonský';
$string['lang:nl'] = 'Holandský';
$string['lang:pl'] = 'Poľský';
$string['lang:pt'] = 'Portugalčina';
$string['lang:ru'] = 'Ruský';
$string['lang:sk'] = 'Slovenčina';
$string['lang:sr'] = 'Srbčina';
$string['lang:sr_cr'] = 'Srbčina (cyrilika)';
$string['lang:sr_lt'] = 'Srbský (latinka)';
$string['lang:zh'] = 'Čínsky';
$string['notallowed'] = 'Tento nástroj je dostupný iba pre učiteľov a manažérov v tomto kurze.';
$string['openpromptbuilder'] = 'Otvoriť generátor AI promptov';
$string['option:lessonplan'] = 'Príprava na hodinu';
$string['option:quiz'] = 'Testové otázky';
$string['option:rubric'] = 'Hodnotiaca rubrika';
$string['option:student'] = 'Pre žiaka';
$string['option:teacher'] = 'Pre učiteľa';
$string['option:worksheet'] = 'Pracovný list / aktivity';
$string['placeholder:agerange'] = 'napr. 15 alebo 10–12';
$string['pluginname'] = 'AI nástroje pre učiteľov – generátor promptov';
$string['privacy:metadata'] = 'Blok Generátor AI promptov neukladá osobné údaje.';
$string['privacy:metadata:claude'] = 'Prompty sa odosielajú spoločnosti Anthropic (Claude), keď učiteľ zvolí tohto poskytovateľa.';
$string['privacy:metadata:coreai'] = 'Prompty sa odovzdávajú podsystému Moodle AI, ktorý ich odošle poskytovateľovi AI nastavenému správcom.';
$string['privacy:metadata:custom'] = 'Prompty sa odosielajú službe kompatibilnej s OpenAI, ktorú nastavil správca, keď učiteľ zvolí tohto poskytovateľa.';
$string['privacy:metadata:deepseek'] = 'Prompty sa odosielajú spoločnosti DeepSeek, keď učiteľ zvolí tohto poskytovateľa.';
$string['privacy:metadata:gemini'] = 'Prompty sa odosielajú spoločnosti Google (Gemini), keď učiteľ zvolí tohto poskytovateľa.';
$string['privacy:metadata:ollama'] = 'Prompty sa odosielajú na server Ollama, ktorý nastavil správca, keď učiteľ zvolí tohto poskytovateľa.';
$string['privacy:metadata:openai'] = 'Prompty sa odosielajú spoločnosti OpenAI, keď učiteľ zvolí tohto poskytovateľa.';
$string['privacy:metadata:prompt'] = 'Prompt, ktorý učiteľ vytvorí a odošle. Môže obsahovať názvy kurzu, témy, lekcie a výstupov a akýkoľvek text, ktorý učiteľ pridá. Neodosielajú sa žiadne identifikátory používateľov.';
$string['prompt:instructions'] = 'Generujte výstup úplne v zadanom jazyku. Uistite sa, že obsah je vhodný pre daný vek/ročník, zodpovedá lokálnemu učebnému plánu keď je to relevantné a priamo podporuje uvedené ciele. Štruktúrujte výstup jasne s nadpismi, podnadpismi a odrážkami podľa potreby.';
$string['prompt:prefix'] = 'Ste expert na didaktický dizajn a pomáhate učiteľovi v kurze Moodle {$a->course}.';
$string['provider:coreai'] = 'Moodle AI';
$string['provider:custom'] = 'Vlastné API';
$string['provider:notconfigured'] = '{$a} (nenastavené)';
$string['purpose:activity'] = 'Návrh aktivity';
$string['purpose:explanation'] = 'Vysvetlenie';
$string['purpose:lessonplan'] = 'Plán hodiny';
$string['purpose:project'] = 'Osnova projektu';
$string['purpose:quiz'] = 'Kvíz/Hodnotenie';
$string['purpose:rubric'] = 'Rubrika';
$string['purpose:summary'] = 'Zhrnutie';
$string['purpose:syllabus'] = 'Sylabus';
$string['setting:apikey'] = 'OpenAI API kľúč';
$string['setting:apikey_desc'] = 'API kľúč pre OpenAI. Ukladaný v konfigurácii Moodle.';
$string['setting:claude_apikey'] = 'Kľúč API Claude';
$string['setting:claude_apikey_desc'] = 'Kľúč API pre Anthropic Claude. Uložený v konfigurácii Moodle.';
$string['setting:claude_model'] = 'Model Claude';
$string['setting:claude_model_desc'] = 'Model, ktorý sa má použiť pri odosielaní výzvy do Claude (napr. claude-3-5-sonnet-latest).';
$string['setting:custom_apikey'] = 'Custom API key (optional)';
$string['setting:custom_apikey_desc'] = 'API key for the custom endpoint. Leave empty if not required.';
$string['setting:custom_endpoint'] = 'Custom API endpoint';
$string['setting:custom_endpoint_desc'] = 'Full URL of a custom OpenAI-compatible endpoint (e.g. http://localhost:1234/v1/chat/completions).';
$string['setting:custom_model'] = 'Custom API model';
$string['setting:custom_model_desc'] = 'Model name to send to the custom endpoint.';
$string['setting:deepseek_apikey'] = 'DeepSeek API key';
$string['setting:deepseek_apikey_desc'] = 'API key for DeepSeek. Obtain from https://platform.deepseek.com/';
$string['setting:deepseek_model'] = 'DeepSeek model';
$string['setting:deepseek_model_desc'] = 'Model to use for DeepSeek (e.g. deepseek-chat, deepseek-reasoner).';
$string['setting:gemini_apikey'] = 'Kľúč API Gemini';
$string['setting:gemini_apikey_desc'] = 'Kľúč API pre Google Gemini. Uložený v konfigurácii Moodle.';
$string['setting:gemini_model'] = 'Model Gemini';
$string['setting:gemini_model_desc'] = 'Model, ktorý sa má použiť pri odosielaní výzvy do Gemini (napr. gemini-1.5-flash).';
$string['setting:max_tokens'] = 'Max tokens';
$string['setting:max_tokens_desc'] = 'Maximum number of tokens (words/characters) in the AI response. Default: 1024. Higher values allow longer responses but cost more. Note: for Gemini this controls maxOutputTokens; for Ollama it controls num_predict.';
$string['setting:model'] = 'OpenAI model';
$string['setting:model_desc'] = 'Model pre chat používaný pri odoslaní promptu do ChatGPT.';
$string['setting:ollama_endpoint'] = 'Ollama koncový bod';
$string['setting:ollama_endpoint_desc'] = 'Základná URL lokálneho Ollama servera (napr. http://localhost:11434).';
$string['setting:ollama_model'] = 'Ollama model';
$string['setting:ollama_model_desc'] = 'Názov lokálneho modelu načítaného v Ollama (napr. llama3, mistral, codellama).';
$string['setting:ollama_num_predict'] = 'Ollama max tokenov (num_predict)';
$string['setting:ollama_num_predict_desc'] = 'Maximálny počet generovaných tokenov (voľba num_predict). Nižšie = rýchlejšie odpovede.';
$string['setting:ollama_schema'] = 'Ollama schéma štruktúrovanej odpovede';
$string['setting:ollama_schema_desc'] = 'Voliteľná JSON schéma na obmedzenie odpovedí Ollama (ponechajte prázdne pre voľný text).';
$string['setting:ollama_timeout'] = 'Ollama časový limit (sekundy)';
$string['setting:ollama_timeout_desc'] = 'Maximálny čas čakania na odpoveď Ollama. Zvýšte pre veľký výstup.';
$string['setting:rate_limit'] = 'Limit požiadaviek (za hodinu)';
$string['setting:rate_limit_desc'] = 'Počet požiadaviek na AI povolených na používateľa za hodinu. Nastavte 0 na vypnutie limitu. Predvolene: 50.';
$string['setting:system_prompt'] = 'Systémový prompt';
$string['setting:system_prompt_desc'] = 'Vlastná inštrukcia odoslaná AI pred každou požiadavkou (platí pre všetkých poskytovateľov). Ak ju necháte prázdnu, použije sa zabudovaná predvolená: "You are a helpful assistant." Zvýšte pri veľkých výstupoch.';
$string['setting:temperature'] = 'Teplota';
$string['setting:temperature_desc'] = 'Určuje náhodnosť odpovedí AI (0,0 = deterministické, 2,0 = veľmi kreatívne). Predvolene: 0,7. Neposiela sa do Claude ani do modelov GPT-5/rady o, ktoré akceptujú iba predvolenú hodnotu.';
$string['setting:templates'] = 'Preddefinované šablóny (JSON)';
$string['setting:templates_export'] = 'Stiahnuť aktuálne používané šablóny ako JSON (upravte ich a výsledok vložte vyššie)';
$string['setting:templates_invalid'] = 'Šablóny musia byť pole JSON objektov, ktoré majú "title" a "prompt", napríklad [{"title": "Glossary", "prompt": "..."}]. Problém: {$a}';
$string['status_connecting'] = 'Pripájanie...';
$string['status_done'] = 'Hotovo';
$string['status_error'] = 'Chyba';
$string['status_error_occurred'] = 'Vyskytla sa chyba';
$string['status_finished'] = 'Dokončené';
$string['status_receiving'] = 'Prijímanie...';
$string['status_started'] = 'Spustené';
$string['status_streaming'] = 'Prenos...';
$string['status_timeout'] = 'Časový limit (neúplné)';
$string['template_bloom_title'] = 'Otázky podľa Bloomovej taxonómie';
$string['template_differentiation_title'] = 'Diferencované aktivity';
$string['template_formative_title'] = 'Formatívna kontrola';
$string['template_homework_title'] = 'Domáce úlohy';
$string['template_lessonplan_title'] = 'Návrh plánu hodiny';
$string['template_project_title'] = 'Zadanie projektu';
$string['template_rubric_title'] = 'Hodnotiaca rubrika';
$string['template_socratic_title'] = 'Sokratovský tútor';
$string['template_summary_title'] = 'Manažérske zhrnutie';
$string['tooltip:editprompt'] = 'Upravte vygenerovaný prompt pred odoslaním';
$string['tooltip:provider_not_configured'] = 'Žiadny poskytovateľ AI nie je nakonfigurovaný.';
$string['view:html'] = 'HTML';
$string['view:htmlcode'] = 'HTML KÓD';
$string['view:raw'] = 'RAW';
$string['view:text'] = 'TEXT';
