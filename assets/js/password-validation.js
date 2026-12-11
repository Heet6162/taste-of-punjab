// ============================================================
// Live Password Strength Meter - Taste of Punjab Registration
// ============================================================

document.addEventListener("DOMContentLoaded", function () {
    var pwdInput = document.getElementById("password");
    var confirmInput = document.getElementById("confirm_password");
    var meterBar = document.getElementById("pwd-meter-bar");
    var ruleLength = document.getElementById("rule-length");
    var ruleUpper = document.getElementById("rule-upper");
    var ruleLower = document.getElementById("rule-lower");
    var ruleNumber = document.getElementById("rule-number");
    var ruleSpecial = document.getElementById("rule-special");
    var matchMsg = document.getElementById("match-msg");
    var submitBtn = document.getElementById("register-submit");

    if (!pwdInput) return;

    function setRule(el, passed, failText) {
        if (passed) {
            el.classList.add("valid");
            el.classList.remove("invalid");
            el.innerHTML = "&#10003; " + el.getAttribute("data-success");
        } else {
            el.classList.add("invalid");
            el.classList.remove("valid");
            el.innerHTML = "&#10007; " + failText;
        }
    }

    function checkStrength() {
        var val = pwdInput.value;
        var checks = {
            length: val.length >= 8,
            upper: /[A-Z]/.test(val),
            lower: /[a-z]/.test(val),
            number: /[0-9]/.test(val),
            special: /[!@#$%^&*(),.?":{}|<>_\-\[\];'`~+=]/.test(val)
        };

        setRule(ruleLength, checks.length, "Add at least 8 characters");
        setRule(ruleUpper, checks.upper, "Add one uppercase letter");
        setRule(ruleLower, checks.lower, "Add one lowercase letter");
        setRule(ruleNumber, checks.number, "Add one number");
        setRule(ruleSpecial, checks.special, "Add one special character");

        var passedCount = 0;
        for (var key in checks) { if (checks[key]) passedCount++; }

        var percent = (passedCount / 5) * 100;
        var color = "#e05656";
        if (passedCount === 5) color = "#3ecf3e";
        else if (passedCount >= 3) color = "#D4AF37";
        else if (passedCount >= 1) color = "#e08a2a";

        if (meterBar) {
            meterBar.style.width = percent + "%";
            meterBar.style.background = color;
        }

        return passedCount === 5;
    }

    function checkMatch() {
        if (!confirmInput || !matchMsg) return true;
        if (confirmInput.value === "") {
            matchMsg.textContent = "";
            return false;
        }
        if (pwdInput.value === confirmInput.value) {
            matchMsg.textContent = "✓ Passwords match";
            matchMsg.style.color = "#3ecf3e";
            return true;
        } else {
            matchMsg.textContent = "✗ Passwords do not match";
            matchMsg.style.color = "#e05656";
            return false;
        }
    }

    pwdInput.addEventListener("keyup", checkStrength);
    pwdInput.addEventListener("keyup", checkMatch);
    if (confirmInput) confirmInput.addEventListener("keyup", checkMatch);

    var form = document.getElementById("register-form");
    if (form) {
        form.addEventListener("submit", function (e) {
            var strong = checkStrength();
            var match = checkMatch();
            if (!strong || !match) {
                e.preventDefault();
                showToast("Please fix password errors before submitting.");
            }
        });
    }
});
