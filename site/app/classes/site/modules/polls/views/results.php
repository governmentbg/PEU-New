<?php

use schema\PollQuestionAnswersEntity;
use schema\PollQuestionsAnsweredGeneralizedEntity;
use vakata\collection\Collection;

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
                        const MY_PALETTE = ["#32357E", "#2B3C8C", "#2A54A1", "#438AC9", "#34B3E7", "#34B3E7", "#66C6DE", "#A0D6E8", "#70B8DC", "#6AA6DB", "#6F8FC7", "#C9C527", "#E5E025", "#ECE65E", "#F4F1B0", "#F5E480", "#FECF16", "#F9B42D", "#F28F25", "#E96E24", "#E45C27"];
                        const CustomColorsPlugin = {
                            id: 'customColors',
                            beforeInit(chart) {
                                const {
                                    type
                                } = chart.config;
                                const datasets = chart.data.datasets;

                                datasets.forEach((dataset, i) => {
                                    if (['pie', 'doughnut', 'polarArea', 'bar'].includes(type)) {
                                        dataset.backgroundColor = dataset.data.map((_, index) =>
                                            MY_PALETTE[index % MY_PALETTE.length]
                                        );
                                    }
                                    if (['line'].includes(type)) {
                                        datasets.forEach((dataset, i) => {
                                            let num = 0;
                                            if (i !== 0) {
                                                num = i + 7;
                                            }
                                            const color = MY_PALETTE[num % MY_PALETTE.length];
                                            dataset.borderColor = dataset.borderColor || color;
                                            dataset.backgroundColor = dataset.backgroundColor || color;
                                        });
                                    }
                                    // Logic for Bar charts (cycle by dataset)
                                    // else {
                                    //     const color = MY_PALETTE[i % MY_PALETTE.length];
                                    //     dataset.backgroundColor = dataset.backgroundColor || color;
                                    //     dataset.borderColor = dataset.borderColor || color;
                                    // }
                                });
                            }
                        };

                        // Clickable HTML legend (pie and bar charts)
                        function createChartLegend(canvas, labels) {
                            const legend = document.createElement("ul");
                            legend.classList.add("chart-legend");

                            labels.forEach((label, index) => {
                                const legendItem = document.createElement("li");

                                const button = document.createElement("button");
                                button.type = "button";
                                button.classList.add("chart-legend__item");
                                button.setAttribute("aria-pressed", "true");

                                const colorSquare = document.createElement("span");
                                colorSquare.classList.add("chart-legend__color");
                                colorSquare.style.backgroundColor = MY_PALETTE[index % MY_PALETTE.length];

                                const legendText = document.createElement("span");
                                legendText.textContent = label;

                                button.addEventListener("click", () => {
                                    const chart = Chart.getChart(canvas);
                                    chart.toggleDataVisibility(index);
                                    chart.update();
                                    const visible = chart.getDataVisibility(index);
                                    button.classList.toggle("is-hidden", !visible);
                                    button.setAttribute("aria-pressed", String(visible));
                                });

                                button.append(colorSquare, legendText);
                                legendItem.appendChild(button);
                                legend.appendChild(legendItem);
                            });

                            return legend;
                        }

                        function createPieLegend(canvas, labels) {
                            const chartBox = canvas.parentNode;
                            const layout = document.createElement("div");
                            layout.classList.add("pie-layout");
                            chartBox.before(layout);
                            layout.append(chartBox, createChartLegend(canvas, labels));
                        }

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
                                                    data-type="pie" >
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
                    
                    <script>
    const allCharts = [...document.querySelectorAll(".question canvas")];
    allCharts.forEach((canvas) => {
        const tabPane = canvas.closest(".tab-pane");

        if (tabPane && !tabPane.classList.contains("active")) {
            const tabButton = document.querySelector(`[data-bs-target="#${tabPane.id}"]`);
            tabButton.addEventListener("shown.bs.tab", () => createChart(canvas.id), { once: true });
            return;
        }
        
        chartDefinitions.forEach((data) => {
            if(canvas.id == data.chartId) {
                createChart(canvas.id, data);
            }

        });
         
    });

    async function createChart(chartId, results) {
        const canvas = document.getElementById(`${chartId}`);
        const chartType = canvas.dataset.type;
        // const chartData = canvas.dataset.source;
        // const response = await fetch(chartData);
        // const data = await response.json();
       
        Chart.register(CustomColorsPlugin);

        let chartAttr = {}
        chartAttr.type = chartType;
        chartAttr.data = results.data;
        chartAttr.options = {};
        chartAttr.options.responsive = true;
        chartAttr.options.maintainAspectRatio = false;

        if (chartType === "pie") {
            chartAttr.options.plugins = {
                "datalabels": {
                    formatter: (value, context) => {
                        return context.chart.data.labels[context.dataIndex];
                    },
                },
                "legend": {
                    display: false
                },
            };

            createPieLegend(canvas, chartAttr.data.labels);
        }

        if (chartType === "bar") {
            const chartLabels = chartAttr.data.labels;

            chartAttr.options.plugins = {
                legend: {
                    display: false
                },
            }

            chartAttr.options.scales = {
                "x": {
                    ticks: {
                        display: false
                    },
                    grid: {
                        display: false,
                        drawBorder: false
                    }
                }

            }

            canvas.parentNode.after(createChartLegend(canvas, chartLabels));
        }

        if (chartType === "line") {
            const datasets = chartAttr.data.datasets;
            // Time axis only for {x: date, y} points; plain number arrays use the labels as categories
            const isTimeSeries = datasets.some((dataset) => dataset.data.some((point) => point && typeof point === "object" && "x" in point));
            const usesY2 = datasets.some((dataset) => dataset.yAxisID === "y2");

            chartAttr.options.scales = {
                y: {
                    beginAtZero: true,
                    type: "linear",
                    position: "left"
                }
            }

            if (isTimeSeries) {
                chartAttr.options.scales.xAxis = {
                    type: 'time',
                    time: {
                        unit: 'month',
                        displayFormats: {
                            year: 'yyyy',
                            month: 'MMM'
                        }
                    }
                };
            }

            if (usesY2) {
                chartAttr.options.scales.y2 = {
                    beginAtZero: true,
                    type: "linear",
                    position: "right"
                };
            }
        }

        new Chart(canvas, chartAttr);

        requestAnimationFrame(() => {
            requestAnimationFrame(() => canvas.classList.add("is-ready"));
        });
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
        'bottomMenu'    => $page->site()->getMenuByName($page->language()->lang(), 'menu_bottom'),
        'footerMenuTop' => $page->site()->getMenuByName($page->language()->lang(), 'footer_menu_top'),
        'footerMenu'    => $page->site()->getMenuByName($page->language()->lang(), 'footer'),
        'page'          => $page
    ]
) ?>