// open / close the profile dropdown
var drop = document.getElementById("profileDrop");
if (drop) {
    drop.querySelector(".dropdown-btn").onclick = function () {
        drop.classList.toggle("open");
    };
    document.onclick = function (ev) {
        if (!drop.contains(ev.target)) {
            drop.classList.remove("open");
        }
    };
}

// select all checkbox in applicants table
var all = document.getElementById("checkAll");
if (all) {
    all.onchange = function () {
        var boxes = document.querySelectorAll(".pick");
        for (var i = 0; i < boxes.length; i++) {
            boxes[i].checked = all.checked;
        }
    };
}

// add drive form: show new company fields only when "new" is chosen
var company = document.getElementById("company_id");
if (company) {
    var showNew = function () {
        document.getElementById("newCompany").style.display = company.value == "new" ? "block" : "none";
    };
    company.onchange = showNew;
    showNew();
}

// announcement form: show only the box needed for the chosen "Send To"
var target = document.getElementById("target");
if (target) {
    var showBoxes = function () {
        var boxes = { "branchBox": "branch", "studentBox": "students", "statusBox": "status" };
        for (var id in boxes) {
            var box = document.getElementById(id);
            if (box) {
                box.style.display = target.value == boxes[id] ? "block" : "none";
            }
        }
    };
    target.onchange = showBoxes;
    showBoxes();
}

// simple form validation - shows a red message under the wrong field
var forms = document.querySelectorAll(".check-form");
for (var f = 0; f < forms.length; f++) {
    forms[f].onsubmit = function () {
        var ok = true;
        var old = this.querySelectorAll(".field-error");
        for (var i = 0; i < old.length; i++) {
            old[i].remove();
        }
        var fields = this.querySelectorAll("[required], [data-rule]");
        for (var i = 0; i < fields.length; i++) {
            var el = fields[i];
            var val = el.value.trim();
            var err = "";
            var rule = el.getAttribute("data-rule");

            if (el.hasAttribute("required") && val == "") {
                err = "This field is required.";
            } else if (val != "" && rule == "mobile" && !/^[6-9][0-9]{9}$/.test(val)) {
                err = "Enter a valid 10 digit mobile number.";
            } else if (val != "" && rule == "gmail" && !/^[a-zA-Z0-9._]+@gmail\.com$/.test(val)) {
                err = "Enter a valid Gmail ID (example@gmail.com).";
            } else if (val != "" && rule == "email" && !/^[^@\s]+@[^@\s]+\.[a-z]{2,}$/i.test(val)) {
                err = "Enter a valid email address.";
            } else if (val != "" && rule == "cgpa" && (isNaN(val) || val < 0 || val > 10)) {
                err = "CGPA must be between 0 and 10.";
            } else if (val != "" && rule == "password" && val.length < 5) {
                err = "Password must have at least 5 characters.";
            } else if (val != "" && rule == "url" && !/^https?:\/\/.+\..+/.test(val)) {
                err = "Link must start with http:// or https://";
            }

            el.classList.remove("invalid");
            if (err != "") {
                ok = false;
                el.classList.add("invalid");
                var span = document.createElement("span");
                span.className = "field-error";
                span.textContent = err;
                el.parentNode.insertBefore(span, el.nextSibling);
            }
        }
        return ok;
    };
}
