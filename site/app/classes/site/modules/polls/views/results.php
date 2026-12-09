<?php

use schema\PollQuestionAnswersEntity;
use schema\PollQuestionsAnsweredGeneralizedEntity;
use \vakata\collection\Collection;
/**
 * @var \vakata\views\View $this
 * @var \site\components\Page $page
 * @var callable $asset
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \schema\PollsEntity $poll
 * @var string $cspNonce
 * @var array $answered
 */
?>
<?php
$this->layout(
    'site::html',
    [ 'title' => $page->title(), 'meta' => $page->getMeta(), 'clss' => $page->getSetting('clss') ]
)
?>
<h1 class="visually-hidden"><?= $this->e($page->title()) ?></h1>
<?= $this->insert(
    'site::header',
    [
        'menu'      => $page->menu(),
        'title'     => $page->site()->name(),
        'homepage'  => $page->site()->getHomepage($page->language()->lang()),
        'page'      => $page
    ]
) ?>
<main>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <?= $this->insert(
            'site::breadcrumb',
            [
                'breadcrumb'    => $page->breadcrumb(),
                'title'         => $poll->getTitle(),
                'subtitle'      => $intl->get('polls.results.title')
            ]
        ) ?>
        <div class="row">
            <div class="col-lg-12">
                <?= $this->insert(
                    'site::meta',
                    [
                        'share'     => $page->url() . '/' . $poll->getUrl() . '/results'
                    ]
                ) ?>
                <div class="col-lg-12">
                    <script nonce="<?= $this->e($cspNonce) ?>">
                        const chartDefinitions = [];
                    </script>
                    <?php $count = count($poll->poll_answered); ?>
                    <?php foreach ($poll->getSections() as $section) : ?>
                        <div class="poll__section">
                            <?php if ($section->getTitle()) : ?>
                                <h2 class="page-title mt-5"><?= $this->e($section->getTitle()) ?></h2>
                            <?php endif ?>
                            <?php foreach ($section->getQuestions() as $question) : ?>
                                <div class="question">
                                    <h2 class="question__title"><?= $this->e($question->getTitle()) ?></h2>
                                    <div class="row justify-content-center">
                                        <div class="col-md-8 col-lg-6">
                                            <div class="chart-container">
                                                <canvas id="chart_<?= $this->e((string) $question->question) ?>"
                                                    data-type="pie">
                                                </canvas>
                                                <script nonce="<?= $this->e($cspNonce) ?>">
                                                    chartDefinitions.push(
                                                        JSON.parse('<?= json_encode([
                                                            'chartId'   => 'chart_' . $this->e((string) $question->question),
                                                            'type'      => 'pie',
                                                            'data'      => [
                                                                'labels'    => $question->type === 1 ?
                                                                    Collection::from($question->poll_question_answers)
                                                                        ->map(function (PollQuestionAnswersEntity $item): string {
                                                                            return $item->title;
                                                                        })
                                                                        ->toArray() :
                                                                    Collection::from($question->poll_questions_answered_generalized)
                                                                        ->map(function (PollQuestionsAnsweredGeneralizedEntity $item): string {
                                                                            return $item->answer;
                                                                        }),
                                                                'datasets'  => [
                                                                    [
                                                                        'data'  => $question->type === 1 ?
                                                                            Collection::from($question->poll_question_answers)
                                                                                ->map(function (PollQuestionAnswersEntity $item) use ($answered): int {
                                                                                    return $answered[$item->answer] ?? 0;
                                                                                })
                                                                                ->toArray() :
                                                                            Collection::from($question->poll_questions_answered_generalized)
                                                                                ->map(function (PollQuestionsAnsweredGeneralizedEntity $item): int {
                                                                                    return $item->result;
                                                                                })
                                                                    ]
                                                                ]
                                                            ]
                                                        ]) ?>'
                                                        )
                                                    );
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                    <script src="<?= $this->e($asset('assets/scripts/chart.js')) ?>"></script>
                    <script nonce="<?= $this->e($cspNonce) ?>">
                        chartDefinitions.forEach(def => {
                            createChart(def);
                        });

                        function createChart(chartAttr) {
                            const ctx = document.getElementById(`${chartAttr.chartId}`);

                            chartAttr.options = {
                                "plugins": {
                                    "legend": {
                                        "labels": {
                                            "color": "#333",
                                            "font": {
                                                "size": 14
                                            }
                                        }
                                    },
                                    "tooltip": {
                                        "backgroundColor": "rgba(0,0,0,0.8)",
                                        "titleColor": "#fff",
                                        "bodyColor": "#eee"
                                    },
                                    "scales": {
                                        "x": {
                                            "ticks": {
                                                "color": "#444"
                                            },
                                            "grid": {
                                                "color": "rgba(0,0,0,0.1)"
                                            }
                                        },
                                        "y": {
                                            "ticks": {
                                                "color": "#444"
                                            },
                                            "grid": {
                                                "color": "rgba(0,0,0,0.1)"
                                            }
                                        }
                                    }
                                }
                            }

                            new Chart(ctx, chartAttr);
                        }
                    </script>
                </div>
            </div>
        </div>
    </div>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
</main>

<?= $this->insert(
    'site::footer',
    [
        'bottomMenu' => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenu' => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'       => $page
    ]
) ?>