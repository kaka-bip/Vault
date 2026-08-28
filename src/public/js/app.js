document.addEventListener("DOMContentLoaded", () => {
  const showStatus = (type, message) => {
    let status = document.querySelector("[data-action-status]");
    if (!status) {
      status = document.createElement("div");
      status.dataset.actionStatus = "";
      document.body.appendChild(status);
    }
    status.className = `action-status ${type}`;
    status.innerHTML = `<span class="status-icon">${type === "success" ? "✓" : type === "error" ? "×" : "…"}</span><span>${message}</span>`;
    requestAnimationFrame(() => status.classList.add("visible"));
    if (type !== "checking") {
      window.setTimeout(() => status.classList.remove("visible"), 2800);
    }
  };

  const query = new URLSearchParams(window.location.search);
  if (query.has("erro")) {
    showStatus("error", "Não foi possível concluir. Confira os dados.");
  }

  document.querySelectorAll("[data-auth-form]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      const password = form.querySelector('[name="senha"]');
      const name = form.querySelector('[name="nome"]');

      if (name && name.value.trim().length < 2) {
        event.preventDefault();
        name.setCustomValidity("Informe seu nome.");
        name.reportValidity();
        showStatus("error", "Informe seu nome.");
        return;
      }

      if (password && password.value.length < 6) {
        event.preventDefault();
        password.setCustomValidity("A senha deve ter pelo menos 6 caracteres.");
        password.reportValidity();
        showStatus("error", "A senha precisa ter pelo menos 6 caracteres.");
        return;
      }

      if (password) {
        password.setCustomValidity("");
      }
      showStatus("checking", "Verificando informações...");
    });
  });

  document.querySelectorAll(".logout_link").forEach((link) => {
    link.addEventListener("click", (event) => {
      showStatus("checking", "Encerrando sessão...");
    });
  });

  document.querySelectorAll("[data-delete]").forEach((link) => {
    link.addEventListener("click", (event) => {
      showStatus("checking", "Removendo lançamento...");
    });
  });

  document.querySelectorAll("form:not([data-ai-form])").forEach((form) => {
    if (!form.matches("[data-auth-form]")) {
      form.addEventListener("submit", () =>
        showStatus("checking", "Salvando informações..."),
      );
    }
  });

  const dialog = document.querySelector("[data-edit-dialog]");
  if (dialog) {
    document.querySelectorAll("[data-edit]").forEach((button) => {
      button.addEventListener("click", () => {
        dialog.querySelector("[data-edit-id]").value = button.dataset.id;
        dialog.querySelector("[data-edit-type]").value = button.dataset.type;
        dialog.querySelector("[data-edit-description]").value =
          button.dataset.description;
        dialog.querySelector("[data-edit-category]").value =
          button.dataset.category;
        dialog.querySelector("[data-edit-value]").value = button.dataset.value;
        dialog.querySelector("[data-edit-date]").value = button.dataset.date;
        dialog.showModal();
      });
    });
    dialog
      .querySelector("[data-edit-close]")
      .addEventListener("click", () => dialog.close());
  }

  const search = document.querySelector("[data-filter-search]");
  const type = document.querySelector("[data-filter-type]");
  const filterTransactions = () => {
    const searchValue = (search?.value || "").toLowerCase().trim();
    const typeValue = type?.value || "";
    document.querySelectorAll("[data-transaction]").forEach((transaction) => {
      const matchesSearch = transaction.dataset.search.includes(searchValue);
      const matchesType = !typeValue || transaction.dataset.type === typeValue;
      transaction.hidden = !(matchesSearch && matchesType);
    });
  };
  search?.addEventListener("input", filterTransactions);
  type?.addEventListener("change", filterTransactions);

  const aiForm = document.querySelector("[data-ai-form]");
  const aiMessages = document.querySelector("[data-ai-messages]");
  aiForm?.addEventListener("submit", async (event) => {
    event.preventDefault();
    const input = aiForm.querySelector("[name='pergunta']");
    const question = input.value.trim();
    if (!question) return;
    aiMessages.insertAdjacentHTML(
      "beforeend",
      `<div class="ai-message user">${question.replace(/[&<>\"']/g, (character) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" })[character])}</div>`,
    );
    input.value = "";
    const loading = document.createElement("div");
    loading.className = "ai-message assistant";
    loading.textContent = "Analisando...";
    aiMessages.appendChild(loading);
    try {
      const response = await fetch("../public/ia.php", {
        method: "POST",
        body: new URLSearchParams({ pergunta: question }),
      });
      const data = await response.json();
      loading.textContent =
        data.resposta || data.erro || "Não consegui responder agora.";
    } catch (error) {
      loading.textContent = "Não foi possível conectar ao assistente agora.";
    }
    aiMessages.scrollTop = aiMessages.scrollHeight;
  });

  const chart = document.querySelector("[data-finance-chart]");
  if (chart) {
    const transactions = JSON.parse(chart.dataset.transactions || "[]");
    const empty = document.querySelector("[data-chart-empty]");
    const context = chart.getContext("2d");
    let chartMode = "bar";
    const drawChart = () => {
      const ratio = window.devicePixelRatio || 1;
      const width = chart.clientWidth;
      const height = chart.clientHeight;
      chart.width = width * ratio;
      chart.height = height * ratio;
      context.setTransform(ratio, 0, 0, ratio, 0, 0);
      context.clearRect(0, 0, width, height);

      if (!transactions.length) {
        empty.hidden = false;
        return;
      }
      empty.hidden = true;

      const months = [...Array(6)].map((_, index) => {
        const date = new Date();
        date.setDate(1);
        date.setMonth(date.getMonth() - (5 - index));
        return {
          key: `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, "0")}`,
          label: date
            .toLocaleDateString("pt-BR", { month: "short" })
            .replace(".", ""),
        };
      });
      const totals = months.map((month) => ({
        receita: 0,
        despesa: 0,
        ...month,
      }));
      transactions.forEach((transaction) => {
        const month = totals.find(
          (item) => item.key === transaction.data_movimentacao.slice(0, 7),
        );
        if (month) month[transaction.tipo] += Number(transaction.valor);
      });
      const maximum = Math.max(
        ...totals.map((month) => Math.max(month.receita, month.despesa)),
        1,
      );
      const padding = { top: 18, right: 16, bottom: 32, left: 42 };
      const plotWidth = width - padding.left - padding.right;
      const plotHeight = height - padding.top - padding.bottom;
      const format = (value) =>
        value >= 1000 ? `${(value / 1000).toFixed(1)}k` : Math.round(value);
      context.font = "12px Poppins, sans-serif";
      context.strokeStyle = "#e8e8e8";
      context.fillStyle = "#777";
      context.lineWidth = 1;
      for (let line = 0; line <= 4; line += 1) {
        const y = padding.top + (plotHeight / 4) * line;
        context.beginPath();
        context.moveTo(padding.left, y);
        context.lineTo(width - padding.right, y);
        context.stroke();
        context.fillText(format(maximum - (maximum / 4) * line), 4, y + 4);
      }
      if (chartMode === "pie") {
        const totalIncome = totals.reduce(
          (sum, month) => sum + month.receita,
          0,
        );
        const totalExpense = totals.reduce(
          (sum, month) => sum + month.despesa,
          0,
        );
        const total = totalIncome + totalExpense;
        const centerX = width / 2;
        const centerY = height / 2;
        const radius = Math.min(width, height) * 0.32;
        let start = -Math.PI / 2;
        [
          [totalIncome, "#0c7c59", "Receitas"],
          [totalExpense, "#d35b47", "Despesas"],
        ].forEach(([value, color]) => {
          const angle = total ? (value / total) * Math.PI * 2 : 0;
          context.beginPath();
          context.moveTo(centerX, centerY);
          context.arc(centerX, centerY, radius, start, start + angle);
          context.closePath();
          context.fillStyle = color;
          context.fill();
          start += angle;
        });
        context.beginPath();
        context.arc(centerX, centerY, radius * 0.58, 0, Math.PI * 2);
        context.fillStyle = "#fff";
        context.fill();
        context.fillStyle = "#222";
        context.textAlign = "center";
        context.font = "600 14px Poppins, sans-serif";
        context.fillText("Total", centerX, centerY - 4);
        context.font = "600 16px Poppins, sans-serif";
        context.fillText(format(total), centerX, centerY + 18);
        context.textAlign = "left";
        return;
      }

      const groupWidth = plotWidth / totals.length;
      const barWidth = Math.min(24, groupWidth * 0.25);
      totals.forEach((month, index) => {
        const center = padding.left + groupWidth * index + groupWidth / 2;
        [
          [month.receita, "#0c7c59", -barWidth - 3],
          [month.despesa, "#d35b47", 3],
        ].forEach(([value, color, offset]) => {
          const barHeight = (value / maximum) * plotHeight;
          context.fillStyle = color;
          context.fillRect(
            center + offset,
            padding.top + plotHeight - barHeight,
            barWidth,
            barHeight,
          );
        });
        context.fillStyle = "#777";
        context.fillText(month.label, center - 14, height - 8);
      });
    };
    document.querySelectorAll("[data-chart-mode]").forEach((button) => {
      button.addEventListener("click", () => {
        chartMode = button.dataset.chartMode;
        document
          .querySelectorAll("[data-chart-mode]")
          .forEach((item) => item.classList.toggle("active", item === button));
        drawChart();
      });
    });
    drawChart();
    window.addEventListener("resize", drawChart);
  }
});
