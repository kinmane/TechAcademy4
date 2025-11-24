// ============================================
// JAVASCRIPT PAINEL ADMINISTRATIVO
// ============================================

// Toggle sidebar em mobile
function toggleSidebar() {
  const sidebar = document.querySelector(".admin-sidebar");
  if (sidebar) {
    sidebar.classList.toggle("active");
  }
}

// Confirmar ações
document.addEventListener("DOMContentLoaded", function () {
  // Confirmar exclusões
  const deleteForms = document.querySelectorAll('form[onsubmit*="confirm"]');
  deleteForms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      if (!confirm("Tem certeza que deseja excluir este item?")) {
        e.preventDefault();
      }
    });
  });

  // Preview de imagem
  const imageInputs = document.querySelectorAll(
    'input[type="file"][accept*="image"]'
  );
  imageInputs.forEach((input) => {
    input.addEventListener("change", function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          // Criar ou atualizar preview
          let preview = input.parentElement.querySelector(".image-preview");
          if (!preview) {
            preview = document.createElement("img");
            preview.className = "image-preview";
            preview.style.maxWidth = "200px";
            preview.style.marginTop = "10px";
            preview.style.borderRadius = "5px";
            input.parentElement.appendChild(preview);
          }
          preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    });
  });

  // Validação de formulários
  const forms = document.querySelectorAll("form");
  forms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      const requiredInputs = form.querySelectorAll("[required]");
      let isValid = true;

      requiredInputs.forEach((input) => {
        if (!input.value.trim()) {
          isValid = false;
          input.style.borderColor = "red";

          // Remover borda vermelha ao digitar
          input.addEventListener("input", function () {
            this.style.borderColor = "";
          });
        }
      });

      if (!isValid && !form.hasAttribute("onsubmit")) {
        e.preventDefault();
        alert("Por favor, preencha todos os campos obrigatórios.");
      }
    });
  });

  // Auto-fechar alertas
  const alerts = document.querySelectorAll(".alert");
  alerts.forEach((alert) => {
    setTimeout(() => {
      alert.style.transition = "opacity 0.3s";
      alert.style.opacity = "0";
      setTimeout(() => alert.remove(), 300);
    }, 5000);
  });
});

// Formatar números
function formatNumber(num) {
  return new Intl.NumberFormat("pt-BR").format(num);
}

// Formatar moeda
function formatCurrency(value) {
  return new Intl.NumberFormat("pt-BR", {
    style: "currency",
    currency: "BRL",
  }).format(value);
}

// Filtrar tabela
function filterTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);

  if (input && table) {
    input.addEventListener("keyup", function () {
      const filter = input.value.toLowerCase();
      const rows = table.querySelectorAll("tbody tr");

      rows.forEach((row) => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
      });
    });
  }
}

// Copiar para clipboard
function copyToClipboard(text) {
  navigator.clipboard.writeText(text).then(() => {
    alert("Copiado para a área de transferência!");
  });
}

// Exportar tabela para CSV
function exportTableToCSV(tableId, filename) {
  const table = document.getElementById(tableId);
  if (!table) return;

  let csv = [];
  const rows = table.querySelectorAll("tr");

  rows.forEach((row) => {
    const cols = row.querySelectorAll("td, th");
    const csvRow = Array.from(cols)
      .map((col) => {
        return '"' + col.textContent.trim().replace(/"/g, '""') + '"';
      })
      .join(",");
    csv.push(csvRow);
  });

  const csvContent = csv.join("\n");
  const blob = new Blob([csvContent], { type: "text/csv" });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = filename || "export.csv";
  a.click();
  window.URL.revokeObjectURL(url);
}

// Imprimir
function printContent(elementId) {
  const element = document.getElementById(elementId);
  if (element) {
    const printWindow = window.open("", "", "height=600,width=800");
    printWindow.document.write("<html><head><title>Imprimir</title>");
    printWindow.document.write(
      "<style>body{font-family:Arial,sans-serif;}</style>"
    );
    printWindow.document.write("</head><body>");
    printWindow.document.write(element.innerHTML);
    printWindow.document.write("</body></html>");
    printWindow.document.close();
    printWindow.print();
  }
}

// Gráficos simples (se necessário)
function createSimpleChart(canvasId, data) {
  // Implementar com Chart.js ou similar se necessário
  console.log("Criar gráfico:", canvasId, data);
}
