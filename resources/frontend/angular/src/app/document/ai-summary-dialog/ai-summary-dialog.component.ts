import { Component, Inject, OnInit } from '@angular/core';
import { MAT_DIALOG_DATA, MatDialogRef } from '@angular/material/dialog';
import { ToastrService } from 'ngx-toastr';
import { environment } from '@environments/environment';
import { LicenseValidatorService } from '@mlglobtech/license-validator-docphp';

@Component({
  selector: 'app-ai-summary-dialog',
  templateUrl: './ai-summary-dialog.component.html',
  styleUrls: ['./ai-summary-dialog.component.scss']
})
export class AiSummaryDialogComponent implements OnInit {
  document: any;
  summaryText: string = '';
  isLoading: boolean = false;
  
  // Directly store the sections instead of using a getter
  parsedSections: any[] = [];

  constructor(
    public dialogRef: MatDialogRef<AiSummaryDialogComponent>,
    @Inject(MAT_DIALOG_DATA) public data: any,
    private toastrService: ToastrService,
    private licenseValidatorService: LicenseValidatorService
  ) {
    this.document = data.document;
  }

  ngOnInit(): void {
    this.fetchSummary();
  }

  fetchSummary(): void {
    if (!this.document || !this.document.id) {
      this.toastrService.error('Document ID is missing');
      return;
    }

    this.isLoading = true;
    this.parsedSections = [];
    this.summaryText = '';

    const bearerToken = this.licenseValidatorService.getBearerToken();
    fetch(`${environment.apiUrl}api/ai/document-summary`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${bearerToken}`
      },
      body: JSON.stringify({ documentId: this.document.id }),
    })
    .then(async (response) => {
      this.isLoading = false;
      if (!response.ok) {
        const errorText = JSON.parse(await response.text())?.message || 'Gagal mengambil ringkasan dari server.';
        this.toastrService.error(errorText);
        return;
      }
      
      const data = await response.json();
      
      // Keep a raw copy for clipboard / download
      this.summaryText = `### 📌 Ringkasan Eksekutif\n${data.overview}\n\n`
                       + `### 🎯 Poin-Poin & Klausul Utama\n${data.key_points}\n\n`
                       + `### ⚠️ Peringatan & Tenggat Waktu\n${data.warnings}\n\n`
                       + `### 💡 Rekomendasi Tindakan\n${data.action_items}`;

      // Map JSON to the 4 sections structure
      this.parsedSections = [
        {
          title: 'Ringkasan Eksekutif',
          icon: 'push_pin',
          colorTheme: 'card-theme-blue',
          badgeText: 'Executive Summary',
          contentHtml: this.formatBodyHtml(data.overview)
        },
        {
          title: 'Poin-Poin & Klausul Utama',
          icon: 'verified',
          colorTheme: 'card-theme-purple',
          badgeText: 'Key Points',
          contentHtml: this.formatBodyHtml(data.key_points)
        },
        {
          title: 'Peringatan & Tenggat Waktu',
          icon: 'warning_amber',
          colorTheme: 'card-theme-amber',
          badgeText: 'Important / Deadlines',
          contentHtml: this.formatBodyHtml(data.warnings)
        },
        {
          title: 'Rekomendasi Tindakan',
          icon: 'lightbulb',
          colorTheme: 'card-theme-emerald',
          badgeText: 'Action Items',
          contentHtml: this.formatBodyHtml(data.action_items)
        }
      ];

    }).catch(err => {
      this.isLoading = false;
      this.toastrService.error('Terjadi kesalahan koneksi saat memuat ringkasan.');
    });
  }

  formatBodyHtml(body: string): string {
    if (!body) return '<p class="text-muted font-italic mb-0">Tidak ada data untuk bagian ini.</p>';

    // 1. Normalize squished bullet points: Llama sometimes streams "- Item A - Item B" on one line
    let formatted = body.replace(/([a-zA-Z0-9.\"\')\b])\s+-\s+(?=[A-Z0-9*\"\'(])/g, '$1\n- ');

    // 2. Escape HTML tags to prevent XSS
    formatted = formatted
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');

    // 3. Process lines into lists and paragraphs
    const lines = formatted.split('\n');
    let html = '';
    let inList = false;

    for (let line of lines) {
      const trimmed = line.trim();
      if (!trimmed) continue;

      if (/^[-*•]\s+/.test(trimmed)) {
        if (!inList) {
          html += '<ul class="clean-bullet-list mb-2">';
          inList = true;
        }
        let itemText = trimmed.replace(/^[-*•]\s+/, '');
        itemText = itemText.replace(/\*\*(.*?)\*\*/g, '<strong class="fw-bold text-dark">$1</strong>');
        html += `<li><span class="bullet-dot"></span><div class="bullet-text">${itemText}</div></li>`;
      } else if (/^\d+\.\s+/.test(trimmed)) {
        if (!inList) {
          html += '<ol class="clean-numbered-list mb-2">';
          inList = true;
        }
        let itemText = trimmed.replace(/^\d+\.\s+/, '');
        itemText = itemText.replace(/\*\*(.*?)\*\*/g, '<strong class="fw-bold text-dark">$1</strong>');
        html += `<li><div class="numbered-text">${itemText}</div></li>`;
      } else {
        if (inList) {
          html += '</ul>';
          inList = false;
        }
        let pText = trimmed.replace(/\*\*(.*?)\*\*/g, '<strong class="fw-bold text-dark">$1</strong>');
        html += `<p class="section-paragraph mb-2">${pText}</p>`;
      }
    }

    if (inList) {
      html += '</ul>';
    }

    return html;
  }

  copyToClipboard(): void {
    if (!this.summaryText) return;
    navigator.clipboard.writeText(this.summaryText).then(() => {
      this.toastrService.success('Ringkasan berhasil disalin ke clipboard!');
    });
  }

  downloadAsNote(): void {
    if (!this.summaryText) return;
    const blob = new Blob([`Executive Summary - ${this.document?.name || 'Document'}\n\n${this.summaryText}`], { type: 'text/plain;charset=utf-8' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `Summary_${this.document?.name || 'document'}.txt`;
    a.click();
    window.URL.revokeObjectURL(url);
  }

  close(): void {
    this.dialogRef.close();
  }
}
