<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;

class ReportController extends Controller
{
    public function index(){
        $reports = Report::all(); // ВЫБИРАЕМ ВСЕ ДАННЫЕ ИЗ ТАБЛИЦЫ РЕПОРТЫ
        return view("report.index",compact("reports")); // я так понимаю возвращаем таблицу данных с ними
    }

    public function destroy(Report $report){
        $report -> delete();
        return redirect()->back();
    }

    public function store(Request $request, Report $report){
        $data = $request -> validate([
            "number" => "string",
            "description" => "string",
        ]);

        $report->create($data);
        return redirect()->back();
    }

    public function edit(Report $report)
    {
        return view('report.edit', compact('report'));
    }

    
    public function update(Request $request, Report $report)
    {
        $data = $request->validate([
            'number' => 'required|string',
            'description' => 'required|string',
        ]);

        $report->update($data); 

        return redirect()->route('report.index');
    }

}