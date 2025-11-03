<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🏥 Hospital Appointment Getter</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>🏥 Book an Appointment</h2>

    <label>Choose Doctor:</label><br>
    <select id="doctor">
      <option value="">--Select Doctor--</option>
    </select><br>

    <label>Your Name:</label><br>
    <input type="text" id="patientName" placeholder="Enter your name"><br>

    <label>Date:</label><br>
    <input type="date" id="date"><br>

    <label>Time:</label><br>
    <input type="time" id="time"><br>

    <button id="bookBtn">Book Appointment</button>

    <div class="appointment-list">
      <h3>📋 My Appointments</h3>
      <div id="appointments"></div>
    </div>
  </div>

  <script>
    // Doctor Data
    const doctorsData = [
      { id: 1, name: "Dr. Priya Sharma", specialization: "Cardiologist" },
      { id: 2, name: "Dr. Arjun Mehta", specialization: "Neurologist" },
      { id: 3, name: "Dr. Sneha Kapoor", specialization: "Dermatologist" },
      { id: 4, name: "Dr. Rakesh Iyer", specialization: "Pediatrician" }
    ];

    // Initialize page
    $(document).ready(function() {
      // Populate doctor dropdown
      doctorsData.forEach(doc => {
        $("#doctor").append(`<option value="${doc.id}">${doc.name} - ${doc.specialization}</option>`);
      });

      // Load appointments on page load
      loadAppointments();

      // Book button click
      $("#bookBtn").click(function() {
        const doctorId = $("#doctor").val();
        const patientName = $("#patientName").val().trim();
        const date = $("#date").val();
        const time = $("#time").val();

        if (!doctorId || !patientName || !date || !time) {
          Swal.fire("⚠️ Incomplete!", "Please fill all fields!", "warning");
          return;
        }

        const doctor = doctorsData.find(d => d.id == doctorId);

        $.post("save_appointment.php", {
          doctor: doctor.name,
          specialization: doctor.specialization,
          patient: patientName,
          date: date,
          time: time
        }, function(response) {
          if (response === "success") {
            Swal.fire("✅ Success!", "Appointment booked successfully!", "success");
            loadAppointments();
            $("input").val("");
            $("#doctor").val("");
          } else {
            Swal.fire("❌ Error!", "Something went wrong.", "error");
          }
        });
      });
    });

    // Load all appointments
    function loadAppointments() {
      $.getJSON("fetch_appointments.php", function(data) {
        $("#appointments").html("");

        if (data.length === 0) {
          $("#appointments").html("<p>No appointments yet.</p>");
          return;
        }

        data.forEach(a => {
          $("#appointments").append(`
            <div class="appointment-item" data-id="${a.id}">
              <b>${a.patient}</b> with <b>${a.doctor}</b> (${a.specialization})<br>
              📅 ${a.date} ⏰ ${a.time}
              <br><button class="deleteBtn" style="margin-top:8px; background:linear-gradient(90deg, #ff4b5c, #ff6a6a); border:none; color:white; padding:6px 12px; border-radius:5px; cursor:pointer;">🗑 Delete</button>
            </div>
          `);
        });

        // Add delete button handler after DOM update
        $(".deleteBtn").click(function() {
          const id = $(this).closest(".appointment-item").data("id");
          deleteAppointment(id);
        });
      });
    }

    // Delete function with SweetAlert confirmation
    function deleteAppointment(id) {
      Swal.fire({
        title: "Are you sure?",
        text: "This appointment will be permanently deleted.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
      }).then((result) => {
        if (result.isConfirmed) {
          $.post("delete_appointment.php", { id: id }, function(response) {
            if (response === "success") {
              Swal.fire("Deleted!", "The appointment has been removed.", "success");
              loadAppointments();
            } else {
              Swal.fire("Error!", "Could not delete appointment.", "error");
            }
          });
        }
      });
    }
  </script>
</body>
</html>
