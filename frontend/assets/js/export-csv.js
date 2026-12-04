(() => {
  "use strict";

  const button = document.getElementById("exportBtn");
  const root = document.getElementById("attendanceHistory");
  const feedback = window.ExportFeedback;
  if (!button || !root || !feedback || !root.dataset.endpoint) return;

  // The history page keeps its filters in the URL as search, from and to.
  // The export endpoint expects employee, date_from and date_to.
  function exportUrl() {
    const page = new URLSearchParams(location.search);
    const query = new URLSearchParams();
    const map = { search: "employee", from: "date_from", to: "date_to" };
    for (const [pageName, apiName] of Object.entries(map)) {
      const value = (page.get(pageName) || "").trim();
      if (value) query.set(apiName, value);
    }
    // The export file sits one folder up from the history API (no /admin/).
    const path = root.dataset.endpoint.replace(/admin\/attendance-history\.php.*$/, "export-attendance-csv.php");
    const url = new URL(path, document.baseURI);
    url.search = query.toString();
    return url;
  }

  function fileName(response) {
    const header = response.headers.get("Content-Disposition") || "";
    const match = /filename="?([^";]+)"?/i.exec(header);
    return match ? match[1] : "attendance.csv";
  }

  async function errorText(response) {
    try {
      const payload = await response.json();
      const text = payload && (payload.error || payload.message);
      return typeof text === "string" ? text : "";
    } catch (error) {
      return "";
    }
  }

  button.addEventListener("click", async (event) => {
    event.preventDefault();
    if (!feedback.startExport(button)) return;
    try {
      const response = await fetch(exportUrl(), {
        method: "GET",
        credentials: "same-origin",
        cache: "no-store",
        headers: { Accept: "text/csv, application/json" }
      });
      const type = response.headers.get("Content-Type") || "";
      if (response.ok && type.includes("text/csv")) {
        const blob = await response.blob();
        const href = URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.href = href;
        link.download = fileName(response);
        document.body.append(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(href), 1000);
        feedback.hide();
      } else if (response.status === 404 && type.includes("application/json")) {
        feedback.showEmpty();
      } else if (response.status === 401) {
        feedback.showError("Your session has expired. Sign in again to export attendance records.");
      } else if (response.status === 403) {
        feedback.showError("Administrator access is required to export attendance records.");
      } else if (response.status === 400) {
        feedback.showError((await errorText(response)) || "Check the date range and search filters.");
      } else {
        feedback.showError();
      }
    } catch (error) {
      feedback.showError();
    } finally {
      feedback.finishExport(button);
    }
  });
})();
