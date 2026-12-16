<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelExport
{
    /**
     * @param  string[]  $entetes
     * @param  iterable<array<int, mixed>>  $lignes
     */
    public static function telecharger(string $fichier, string $feuilleNom, array $entetes, iterable $lignes): StreamedResponse
    {
        $classeur = new Spreadsheet();
        $feuille = $classeur->getActiveSheet();
        $feuille->setTitle(mb_substr($feuilleNom, 0, 31));

        $ecrire = function (int $col, int $row, mixed $v) use ($feuille) {
            $type = is_int($v) || is_float($v) ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING;
            $feuille->setCellValueExplicit(Coordinate::stringFromColumnIndex($col).$row, $v ?? '', $type);
        };

        foreach ($entetes as $i => $titre) {
            $ecrire($i + 1, 1, $titre);
        }

        $row = 2;
        foreach ($lignes as $ligne) {
            foreach (array_values($ligne) as $i => $v) {
                $ecrire($i + 1, $row, $v);
            }
            $row++;
        }

        $derniere = Coordinate::stringFromColumnIndex(count($entetes));
        $feuille->getStyle("A1:{$derniere}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E4D8C']],
        ]);
        foreach (range(1, count($entetes)) as $i) {
            $feuille->getColumnDimensionByColumn($i)->setAutoSize(true);
        }
        $feuille->freezePane('A2');

        return response()->streamDownload(
            fn () => (new Xlsx($classeur))->save('php://output'),
            $fichier,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }
}