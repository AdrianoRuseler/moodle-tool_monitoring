<?php
// This file is part of the tool_monitoring plugin for Moodle - https://moodle.org/
//
// tool_monitoring is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// tool_monitoring is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with tool_monitoring.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Brazilian Portuguese language strings for the component.
 *
 * @link https://docs.moodle.org/dev/String_API Moodle docs String API
 *
 * @package    tool_monitoring
 * @copyright  2025 MootDACH DevCamp
 *             Daniel Fainberg <d.fainberg@tu-berlin.de>
 *             Martin Gauk <martin.gauk@tu-berlin.de>
 *             Sebastian Rupp <sr@artcodix.com>
 *             Malte Schmitz <mal.schmitz@uni-luebeck.de>
 *             Melanie Treitinger <melanie.treitinger@ruhr-uni-bochum.de>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['cachedef_metric_tags'] = 'Tags que podem ser associadas às métricas gerenciadas';
$string['cachedef_metrics'] = 'Métricas gerenciadas (incluindo as instâncias de tags associadas)';

$string['error:form_data_value_missing'] = 'Falta um valor para o campo "{$a->fieldname}" nos dados do formulário.';
$string['error:json_invalid'] = 'O JSON encontrado é inválido ou o tipo no nível superior está incorreto.';
$string['error:json_key_missing'] = 'Falta a chave "{$a->key}" no objeto JSON.';
$string['error:metric_calculation_failed'] = 'Não foi possível calcular a métrica "{$a->qualifiedname}".';
$string['error:metric_name_invalid'] = 'A métrica do componente "{$a->component}" tem um nome inválido: "{$a->name}"';
$string['error:metric_not_found'] = 'Não há nenhuma métrica registrada com o nome qualificado "{$a->qualifiedname}".';
$string['error:quiz_attempts_in_progress_config:input_invalid'] = 'Entrada inválida';
$string['error:simple_metric_config_constructor_missing'] = 'A classe "{$a->classname}" não tem um construtor.';
$string['error:tag_not_found'] = 'Não existe nenhuma tag chamada "{$a->tagname}" na coleção "{$a->collectionname}".';
$string['error:tags_disabled'] = 'As tags estão desabilitadas em todo o site ou a área de tags "{$a->itemtype}" está desabilitada.';
$string['error:users_online_config:timewindows_invalid'] = 'Janela(s) de tempo inválida(s): {$a}';

$string['event:metric_config_updated'] = 'Configuração da métrica atualizada';
$string['event:metric_deleted'] = 'Métrica excluída';
$string['event:metric_disabled'] = 'Métrica desabilitada';
$string['event:metric_enabled'] = 'Métrica habilitada';

$string['metric:courses_desc'] = 'Número atual de cursos';
$string['metric:overdue_tasks_desc'] = 'Número de tarefas (exceto as desabilitadas) cuja próxima execução não está no futuro';
$string['metric:quiz_attempts_in_progress_config:maxdeadlineseconds'] = 'Tempo máximo até o prazo final';
$string['metric:quiz_attempts_in_progress_config:maxdeadlineseconds_help'] = 'Não contar tentativas cujo prazo final esteja a mais do que este número de segundos.';
$string['metric:quiz_attempts_in_progress_config:maxidleseconds'] = 'Tempo máximo de inatividade';
$string['metric:quiz_attempts_in_progress_config:maxidleseconds_help'] = 'Não contar tentativas inativas há mais do que este número de segundos.';
$string['metric:quiz_attempts_in_progress_desc'] = 'Número de tentativas de questionário em andamento com prazo final próximo';
$string['metric:user_accounts_desc'] = 'Número atual de contas de usuário';
$string['metric:users_online_config:timewindows'] = 'Janela de tempo (segundos)';
$string['metric:users_online_config:timewindows_help'] = 'Número de segundos desde o último acesso do usuário para que ele seja contado como online. É possível informar vários valores, separados por vírgulas; a métrica produzirá um valor separado para cada janela de tempo.';
$string['metric:users_online_desc'] = 'Número de usuários que acessaram o site recentemente';

$string['monitoring:manage_metrics'] = 'Gerenciar e configurar métricas de monitoramento';

$string['pluginname'] = 'Monitoramento';

$string['privacy:metadata:tool_monitoring_metrics'] = 'Métricas de monitoramento registradas e suas configurações para todo o site.';
$string['privacy:metadata:tool_monitoring_metrics:usermodified'] = 'O ID do último usuário que habilitou, desabilitou ou configurou a métrica.';

$string['settings:actions'] = 'Ações';
$string['settings:component'] = 'Componente';
$string['settings:configure'] = 'Configurar';
$string['settings:configure_metric'] = 'Configurar métrica';
$string['settings:description'] = 'Descrição';
$string['settings:edit_tag'] = 'Editar a tag {$a}';
$string['settings:exporters'] = 'Exportadores disponíveis';
$string['settings:manage_tags'] = 'Gerenciar tags';
$string['settings:metric_enabled'] = 'Métrica habilitada';
$string['settings:metrics_overview'] = 'Visão geral das métricas disponíveis';
$string['settings:metrics_overview_show_all'] = 'Mostrar todas as métricas';
$string['settings:name'] = 'Nome';
$string['settings:tag_filter'] = 'Filtro:';
$string['settings:type'] = 'Tipo';

$string['subplugintype_monitoringexporter'] = 'Tipo de exportador';
$string['subplugintype_monitoringexporter_plural'] = 'Tipos de exportador';

$string['tagarea_tool_monitoring_metrics'] = 'Métricas';
$string['tagcollection_monitoring'] = 'Monitoramento';

$string['testing:metric:test_simple_metric_config:notpromotedstring'] = 'String com valor padrão; não promovida a nenhuma propriedade.';
$string['testing:metric:test_simple_metric_config:privatereadonlyfloat'] = 'Float com valor padrão; promovido a propriedade privada.';
$string['testing:metric:test_simple_metric_config:protectedint'] = 'Inteiro com valor padrão; promovido a propriedade protegida.';
$string['testing:metric:test_simple_metric_config:publicbool'] = 'Booleano com valor padrão; promovido a propriedade pública.';
$string['testing:metric:test_simple_metric_config:publicobj'] = 'Objeto com valor padrão; promovido a propriedade pública.';
$string['testing:metric:test_simple_metric_config:publicstringrequired'] = 'String obrigatória; promovida a propriedade pública.';
$string['testing:metric:test_simple_metric_config:publicstringrequired_help'] = 'Texto de ajuda para o item acima.';
$string['testing:metric:test_simple_metric_config:publicunion'] = 'União de tipos com valor padrão; promovida a propriedade pública.';
