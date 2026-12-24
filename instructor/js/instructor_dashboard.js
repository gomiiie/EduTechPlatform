// Live search of the sample courses (AJAX + JSON)
function searchCourses() {
  var xttp = new XMLHttpRequest();
  let searchdata = document.getElementById("searchkey").value;

  xttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      let courses = JSON.parse(this.responseText);
      let table = document.getElementById("course_table");

      // remove old rows (keep the header row)
      while (table.rows.length > 1) {
        table.deleteRow(1);
      }

      if (courses.length == 0) {
        table.insertRow(-1).innerHTML = "<td colspan='6'> No course found </td>";
      }

      for (let i = 0; i < courses.length; i++) {
        let c = courses[i];
        table.insertRow(-1).innerHTML =
          "<td>" + c.title + "</td>" +
          "<td>" + c.category + "</td>" +
          "<td>" + c.price + "</td>" +
          "<td>" + c.lessons + "</td>" +
          "<td>" + c.students + "</td>" +
          "<td><button class='btn btn-small' type='button'> View </button></td>";
      }
    }
  };

  xttp.open("GET", "../../control/instructor_search_control.php?searchkey=" + encodeURIComponent(searchdata), true);
  xttp.send();
}

document.getElementById("searchkey").onkeyup = searchCourses;
