<?php
// Name: Osei Derrick Mensah | Student ID: 22484814 | Question 4
declare(strict_types=1);

require __DIR__ . '/Exporters.php';

$rows = [
    ["ID" => "10000001", "Name" => "Ama Mensah", "Score" => 85],
    ["ID" => "10000002", "Name" => "Kofi Boateng", "Score" => 72],
    ["ID" => "10000003", "Name" => "Esi Owusu", "Score" => 91],
];

$exporters = [
    new CsvExporter("Lab Scores", "2026-12-27"),
    new MarkdownExporter("Lab Scores", "2026-12-27"),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved to: " . saveReport($exporter, $rows, "lab-scores") . "\n\n";
}

try {
    new ReportExporter("Test", "2026-12-27");
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}