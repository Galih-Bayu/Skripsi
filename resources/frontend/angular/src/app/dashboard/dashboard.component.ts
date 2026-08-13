import { Component, OnInit } from '@angular/core';
import { BaseComponent } from '../base.component';
import { SecurityService } from '../core/security/security.service';

@Component({
  selector: 'app-dashboard',
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.scss'],
})
export class DashboardComponent extends BaseComponent implements OnInit {
  constructor(private securityService: SecurityService) {
    super();
  }

  ngOnInit(): void {
  }

  get hasHrdChartPermission(): boolean {
    return this.securityService.hasClaim('DASHBOARD_VIEW_HRD_EXPIRY_CHART');
  }
}
