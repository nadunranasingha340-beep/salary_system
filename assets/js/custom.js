$(document).ready(function () {
  let salaryTrendChartInstance = null;
  let deptChartInstance = null;

  // SIDEBAR TOGGLE
  $("#toggleSidebar").on("click", function () {
    $("#sidebar").toggleClass("collapsed");
    $("#mainContent").toggleClass("expanded");
  });

  // NAVIGATION
  function loadPage(page, params) {
    let url = "";
    let title = "Dashboard";
    switch (page) {
      case "dashboard":
        url = "modules/dashboard/index.php";
        title = "Dashboard";
        break;
      case "employees":
        url = "modules/employees/index.php";
        title = "Employees";
        break;
      case "salaries":
        url = "modules/salaries/index.php";
        title = "Salary Management";
        break;
      case "reports":
        url = "modules/reports/index.php";
        title = "Reports";
        break;
      default:
        url = "modules/dashboard/index.php";
        title = "Dashboard";
    }
    $("#pageTitle").text(title);
    $("#pageContent").html(
      '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 text-muted">Loading ' +
        title +
        "…</p></div>",
    );

    $.ajax({
      url: url,
      type: "GET",
      data: params || {},
      success: function (res) {
        const temp = document.createElement("div");
        temp.innerHTML = res;
        temp.querySelectorAll("script").forEach(function (s) {
          $.globalEval(s.textContent || s.innerText || "");
        });
        $("#pageContent").html(res);
        if (page === "dashboard") initDashboardCharts();
        bindDynamicEvents();
      },
      error: function () {
        $("#pageContent").html(
          '<div class="alert alert-danger m-4"><i class="bi bi-exclamation-triangle-fill me-2"></i> Failed to load page. Please refresh.</div>',
        );
      },
    });

    $(".sidebar-nav .nav-link").removeClass("active");
    $('.sidebar-nav .nav-link[data-page="' + page + '"]').addClass("active");
  }

  //  DYNAMIC EVENT BINDING
  function bindDynamicEvents() {
    // Delete employee
    $(".delete-employee")
      .off("click")
      .on("click", function () {
        const id = $(this).data("id");
        const name = $(this).data("name");
        swal(
          {
            title: "Delete Employee?",
            text: "Are you sure you want to delete " + name + "?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete",
          },
          function (isConfirm) {
            if (isConfirm) {
              $.ajax({
                url: "modules/employees/delete.php",
                type: "POST",
                data: { id: id },
                dataType: "json",
                success: function (res) {
                  if (res.status === "success") {
                    swal("Deleted!", res.message, "success");
                    loadPage("employees");
                  } else {
                    swal("Error!", res.message, "error");
                  }
                },
                error: function () {
                  swal("Error!", "Server error occurred.", "error");
                },
              });
            }
          },
        );
      });

    // Delete salary
    $(".delete-salary")
      .off("click")
      .on("click", function () {
        const id = $(this).data("id");
        swal(
          {
            title: "Delete Salary Record?",
            text: "This action cannot be undone.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete",
          },
          function (isConfirm) {
            if (isConfirm) {
              $.ajax({
                url: "modules/salaries/delete.php",
                type: "POST",
                data: { id: id },
                dataType: "json",
                success: function (res) {
                  if (res.status === "success") {
                    swal("Deleted!", res.message, "success");
                    loadPage("salaries");
                  } else {
                    swal("Error!", res.message, "error");
                  }
                },
                error: function () {
                  swal("Error!", "Server error occurred.", "error");
                },
              });
            }
          },
        );
      });

    // Employee form submit (via delegation)
    $(document)
      .off("submit", "#employeeForm")
      .on("submit", "#employeeForm", function (e) {
        e.preventDefault();
        const form = $(this);
        const action = form.find('input[name="action"]').val();
        const url =
          action === "edit"
            ? "modules/employees/edit_process.php"
            : "modules/employees/add_process.php";
        $.ajax({
          url: url,
          type: "POST",
          data: form.serialize(),
          dataType: "json",
          success: function (res) {
            if (res.status === "success") {
              swal("Success!", res.message, "success");
              $("#employeeModal").modal("hide");
              loadPage("employees");
            } else {
              swal("Error!", res.message, "error");
            }
          },
          error: function () {
            swal("Error!", "Server error occurred.", "error");
          },
        });
      });

    // Salary form submit
    $(document)
      .off("submit", "#salaryForm")
      .on("submit", "#salaryForm", function (e) {
        e.preventDefault();
        const form = $(this);
        const action = form.find('input[name="action"]').val();
        const url =
          action === "edit"
            ? "modules/salaries/edit_process.php"
            : "modules/salaries/add_process.php";
        $.ajax({
          url: url,
          type: "POST",
          data: form.serialize(),
          dataType: "json",
          success: function (res) {
            if (res.status === "success") {
              swal("Success!", res.message, "success");
              $("#salaryModal").modal("hide");
              loadPage("salaries");
            } else {
              swal("Error!", res.message, "error");
            }
          },
          error: function () {
            swal("Error!", "Server error occurred.", "error");
          },
        });
      });

    // Report filter
    $(document)
      .off("submit", "#reportFilter")
      .on("submit", "#reportFilter", function (e) {
        e.preventDefault();
        $.ajax({
          url: "modules/reports/index.php",
          type: "GET",
          data: $(this).serialize(),
          success: function (html) {
            $("#pageContent").html(html);
            bindDynamicEvents(); // re-bind for new content
          },
          error: function () {
            swal("Error!", "Could not load report.", "error");
          },
        });
      });

    // Export Excel
    $(document)
      .off("click", "#exportExcelBtn")
      .on("click", "#exportExcelBtn", function () {
        const $form = $("#exportExcelForm");
        $form
          .find('input[name="from_date"]')
          .val($('input[name="from_date"]').val());
        $form
          .find('input[name="to_date"]')
          .val($('input[name="to_date"]').val());
        $form
          .find('input[name="employee_id"]')
          .val($('select[name="employee_id"]').val());
        $form.attr("action", "modules/reports/export.php");
        $form[0].submit();
      });
  }

  //  MODAL OPEN FUNCTIONS
  window.openEmployeeModal = function (action, id = null) {
    let url =
      "modules/employees/" + (action === "edit" ? "edit.php" : "add.php");
    if (id) url += "?id=" + id;
    $.ajax({
      url: url,
      success: function (html) {
        $("#employeeModalBody").html(html);
        $("#employeeModalTitle").text(
          action === "edit" ? "Edit Employee" : "Add Employee",
        );
        $("#employeeModal").modal("show");
        // Re-bind dynamic events inside modal (if any)
      },
      error: function () {
        swal("Error", "Could not load form", "error");
      },
    });
  };

  window.openSalaryModal = function (action, id = null) {
    let url =
      "modules/salaries/" + (action === "edit" ? "edit.php" : "add.php");
    if (id) url += "?id=" + id;
    $.ajax({
      url: url,
      success: function (html) {
        $("#salaryModalBody").html(html);
        $("#salaryModalTitle").text(
          action === "edit" ? "Edit Salary" : "Add Salary",
        );
        $("#salaryModal").modal("show");
      },
      error: function () {
        swal("Error", "Could not load form", "error");
      },
    });
  };

  //  CHART INIT (dashboard)
  window.initDashboardCharts = function () {
    if (typeof Chart === "undefined") {
      console.error("Chart.js is not loaded");
      return;
    }
    if (!window.dashboardChartData) {
      console.error("dashboardChartData is not defined");
      return;
    }
    if (salaryTrendChartInstance) {
      salaryTrendChartInstance.destroy();
      salaryTrendChartInstance = null;
    }
    if (deptChartInstance) {
      deptChartInstance.destroy();
      deptChartInstance = null;
    }

    const chartData = window.dashboardChartData || {};
    const trendData = chartData.trend || {};
    const distData = chartData.distribution || {};

    const ctx1 = document.getElementById("salaryTrendChart");
    if (ctx1) {
      salaryTrendChartInstance = new Chart(ctx1, {
        type: "line",
        data: {
          labels: trendData.labels || [],
          datasets: [
            {
              label: "Total Salary (LKR)",
              data: trendData.values || [],
              borderColor: "#4e73df",
              backgroundColor: "rgba(78, 115, 223, 0.1)",
              fill: true,
              tension: 0.3,
            },
          ],
        },
        options: { responsive: true, maintainAspectRatio: false },
      });
      console.log("Trend chart created", salaryTrendChartInstance);
    }

    const ctx2 = document.getElementById("deptChart");
    if (ctx2) {
      deptChartInstance = new Chart(ctx2, {
        type: "doughnut",
        data: {
          labels: distData.labels || [],
          datasets: [
            {
              data: distData.values || [],
              backgroundColor: [
                "#4e73df",
                "#1cc88a",
                "#36b9cc",
                "#f6c23e",
                "#e74a3b",
                "#858796",
                "#dddfeb",
              ],
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { position: "bottom" } },
        },
      });
      console.log("Dept chart created", deptChartInstance);
    }
  };

  // SIDEBAR NAV CLICK
  $(".sidebar-nav .nav-link[data-page]").on("click", function (e) {
    e.preventDefault();
    const page = $(this).data("page");
    loadPage(page);
  });

  // LOGOUT
  $("#logoutBtn").on("click", function (e) {
    e.preventDefault();
    swal(
      {
        title: "Logout?",
        text: "Are you sure you want to logout?",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, logout",
      },
      function (isConfirm) {
        if (isConfirm) {
          swal(
            "Logged out",
            "You have been logged out successfully.",
            "success",
          );
          // In real app: window.location.href = 'login.php';
        }
      },
    );
  });

  // LOAD DASHBOARD BY DEFAULT
  loadPage("dashboard");
});
