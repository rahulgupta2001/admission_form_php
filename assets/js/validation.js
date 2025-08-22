// Full name auto-fill including Title
function autoFullName(ids = {
    title: 'select[name="title"]',
    f: "#first_name",
    m: "#middle_name",
    l: "#last_name",
    full: "#full_name"
}) {
    function update() {
        const title = document.querySelector(ids.title)?.value.trim() || "";
        const f = document.querySelector(ids.f)?.value.trim() || "";
        const m = document.querySelector(ids.m)?.value.trim() || "";
        const l = document.querySelector(ids.l)?.value.trim() || "";
        const fullField = document.querySelector(ids.full);
        if (fullField) fullField.value = [title, f, m, l].filter(Boolean).join(" ");
    }

    ["input","change"].forEach(evt => {
        ["title","f","m","l"].forEach(k => {
            const el = k === "title" ? document.querySelector(ids.title) : document.querySelector(ids[k]);
            if (el) el.addEventListener(evt, update);
        });
    });

    update(); // initialize immediately
}

// Age auto from DOB
function autoAge(dobSel, ageSel) {
    function update() {
        const dobVal = document.querySelector(dobSel)?.value;
        if (!dobVal) return;
        const dob = new Date(dobVal);
        const now = new Date();
        let age = now.getFullYear() - dob.getFullYear();
        const m = now.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && now.getDate() < dob.getDate())) age--;
        const ageField = document.querySelector(ageSel);
        if (ageField) ageField.value = Math.max(age, 0);
    }
    const dobField = document.querySelector(dobSel);
    if (dobField) ["input","change"].forEach(e => dobField.addEventListener(e, update));
    update();
}

// Auto set gender based on Title
function autoGender(titleSel = 'select[name="title"]', genderSel = 'select[name="gender"]') {
    const title = document.querySelector(titleSel);
    const gender = document.querySelector(genderSel);
    if (!title || !gender) return;

    function updateGender() {
        if(title.value === "Mr.") gender.value = "Male";
        else if(title.value === "Mrs.") gender.value = "Female";
        else gender.value = ""; // reset for other titles
    }

    ["input","change"].forEach(evt => title.addEventListener(evt, updateGender));
    updateGender(); // initialize immediately
}

// Initialize all auto features immediately
autoFullName();                        
autoAge('#dob','#age');                
autoGender();
