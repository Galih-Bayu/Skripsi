import { Component, Inject, OnInit, ViewChild, ElementRef } from '@angular/core';
import { MAT_DIALOG_DATA, MatDialogRef } from '@angular/material/dialog';
import { ToastrService } from 'ngx-toastr';
import { environment } from '@environments/environment';
import { LicenseValidatorService } from '@mlglobtech/license-validator-docphp';

interface ChatMessage {
  role: 'user' | 'assistant';
  content: string;
  isStreaming?: boolean;
}

@Component({
  selector: 'app-ai-rag-chat-dialog',
  templateUrl: './ai-rag-chat-dialog.component.html',
  styleUrls: ['./ai-rag-chat-dialog.component.scss']
})
export class AiRagChatDialogComponent implements OnInit {
  @ViewChild('chatContainer') chatContainer!: ElementRef;

  document?: any;
  mode: 'single' | 'multi' = 'single';
  chatMessages: ChatMessage[] = [];
  currentInput: string = '';
  isLoading: boolean = false;

  quickChips: string[] = [
    'Sebutkan klausul dan poin terpenting',
    'Kapan batas waktu atau jatuh tempo dokumen ini?',
    'Siapa pihak penandatangan yang terlibat?',
    'Apakah ada risiko atau kewajiban khusus yang diatur?'
  ];

  constructor(
    public dialogRef: MatDialogRef<AiRagChatDialogComponent>,
    @Inject(MAT_DIALOG_DATA) public data: any,
    private toastrService: ToastrService,
    private licenseValidatorService: LicenseValidatorService
  ) {
    if (data && data.document) {
      this.document = data.document;
      this.mode = 'single';
    } else {
      this.mode = 'multi';
      this.quickChips = [
        'Dokumen mana saja yang membahas tentang anggaran atau kontrak?',
        'Sebutkan dokumen terbaru yang berkaitan dengan kebijakan HRD',
        'Rangkum temuan penting dari dokumen hasil Deep Search ini',
        'Siapa saja penanggung jawab dalam dokumen-dokumen ini?'
      ];
    }
  }

  ngOnInit(): void {
    // Add initial welcome message from AI Assistant
    const titleText = this.mode === 'single'
      ? `Halo! Saya AI RAG Assistant khusus untuk dokumen **"${this.document?.name}"**. Silakan tanyakan apa saja mengenai isi dokumen ini!`
      : `Halo! Saya AI RAG Assistant untuk hasil **Deep Search**. Silakan tanyakan apa saja lintas-dokumen dari seluruh basis data yang terindeks!`;

    this.chatMessages.push({
      role: 'assistant',
      content: titleText,
      isStreaming: false
    });
  }

  sendQuestion(questionText?: string): void {
    const textToSend = (questionText || this.currentInput || '').trim();
    if (!textToSend || this.isLoading) return;

    this.currentInput = '';

    // Add user message
    this.chatMessages.push({
      role: 'user',
      content: textToSend,
      isStreaming: false
    });

    // Add placeholder assistant message
    const assistantMsg: ChatMessage = {
      role: 'assistant',
      content: '',
      isStreaming: true
    };
    this.chatMessages.push(assistantMsg);
    this.isLoading = true;
    this.scrollToBottom();

    const bearerToken = this.licenseValidatorService.getBearerToken();
    const payload: any = {
      question: textToSend,
      chatHistory: this.chatMessages.slice(0, -1) // Exclude current placeholder
    };

    if (this.mode === 'single' && this.document?.id) {
      payload.documentId = this.document.id;
    }

    fetch(`${environment.apiUrl}api/ai/document-qa`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${bearerToken}`
      },
      body: JSON.stringify(payload),
    }).then(async (response) => {
      if (!response.ok) {
        assistantMsg.isStreaming = false;
        this.isLoading = false;
        const errorText = JSON.parse(await response.text())?.message || 'Gagal terhubung dengan layanan AI.';
        assistantMsg.content = `❌ *${errorText}*`;
        return;
      }
      const reader = response.body?.getReader();
      if (!reader) {
        assistantMsg.isStreaming = false;
        this.isLoading = false;
        return;
      }
      const decoder = new TextDecoder('utf-8');
      while (true) {
        const { done, value } = await reader.read();
        if (done) break;
        const chunk = decoder.decode(value, { stream: true });
        const lines = chunk.split('\n').filter(line => line.startsWith('data: '));
        for (const line of lines) {
          const payloadStr = line.replace('data: ', '');
          try {
            const parsed = JSON.parse(payloadStr);
            if (parsed.text === '##[[DONE]]##') {
              assistantMsg.isStreaming = false;
              this.isLoading = false;
              this.scrollToBottom();
              return;
            }
            if (parsed.text) {
              assistantMsg.content += parsed.text;
              this.scrollToBottom();
            }
          } catch (e) {
            // Ignore partial chunks
          }
        }
      }
      assistantMsg.isStreaming = false;
      this.isLoading = false;
    }).catch(err => {
      assistantMsg.isStreaming = false;
      this.isLoading = false;
      assistantMsg.content = '❌ *Terjadi kesalahan koneksi jaringan atau server saat memproses pertanyaan.*';
    });
  }

  onChipClick(chipText: string): void {
    this.sendQuestion(chipText);
  }

  scrollToBottom(): void {
    setTimeout(() => {
      if (this.chatContainer && this.chatContainer.nativeElement) {
        this.chatContainer.nativeElement.scrollTop = this.chatContainer.nativeElement.scrollHeight;
      }
    }, 50);
  }

  close(): void {
    this.dialogRef.close();
  }
}
