import { Component, OnInit } from '@angular/core';
import { DashboradService } from '../dashboard.service';
import { Color, ScaleType } from '@swimlane/ngx-charts';

@Component({
  selector: 'app-hrd-contract-deadline-chart',
  templateUrl: './hrd-contract-deadline-chart.component.html',
  styleUrls: ['./hrd-contract-deadline-chart.component.scss']
})
export class HrdContractDeadlineChartComponent implements OnInit {
  results: any[] = [];
  view: any[] = [700, 400];

  colorScheme: Color = {
    name: 'customHrdScheme',
    selectable: true,
    group: ScaleType.Ordinal,
    domain: ['#ef4444', '#f59e0b', '#10b981', '#6366f1']
  };

  customColors = [
    { name: '< 1 Bulan (Kritis)', value: '#ef4444' },
    { name: '1 - 3 Bulan (Peringatan)', value: '#f59e0b' },
    { name: '4 - 6 Bulan (Pemantauan)', value: '#10b981' },
    { name: '> 6 Bulan (Jangka Panjang)', value: '#6366f1' }
  ];

  constructor(private dashboardService: DashboradService) { }

  ngOnInit(): void {
    this.getContractChartData();
  }

  getContractChartData() {
    this.dashboardService.getContractDeadlineChart().subscribe(data => {
      this.results = data;
    });
  }
}
