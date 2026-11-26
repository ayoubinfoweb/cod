// produit js
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("open");
    document.getElementById("overlay").classList.toggle("show");
}
document.querySelectorAll(".sidebar-menu a").forEach((a) => {
    a.addEventListener("click", () => {
        if (window.innerWidth <= 768) toggleSidebar();
    });
});

function filtrer() {
    const prod = document.getElementById("searchProduit").value.toLowerCase();
    const date = document.getElementById("searchDate").value;
    const statut = document.getElementById("searchStatut").value;

    document.querySelectorAll("#demandesBody tr").forEach((tr) => {
        const okProd = !prod || tr.dataset.produit.includes(prod);
        const okDate = !date || tr.dataset.date === date;
        const okStatut = !statut || tr.dataset.statut === statut;
        tr.style.display = okProd && okDate && okStatut ? "" : "none";
    });
}

function resetFiltre() {
    document.getElementById("searchProduit").value = "";
    document.getElementById("searchDate").value = "";
    document.getElementById("searchStatut").value = "";
    document
        .querySelectorAll("#demandesBody tr")
        .forEach((tr) => (tr.style.display = ""));
}

function changerStatut(select) {
    const tr = select.closest("tr");
    const val = select.value;
    tr.dataset.statut = val;

    const badge = tr.querySelector(".statut");
    badge.className = "statut " + val;
    badge.textContent =
        val === "attente"
            ? "En attente"
            : val === "confirmee"
              ? "Confirmée"
              : "Livrée";
}

function supprimer(btn) {
    if (confirm("Supprimer cette demande ?")) btn.closest("tr").remove();
}

// dashbord js

document.getElementById("today").textContent = new Date().toLocaleDateString(
    "fr-FR",
    {
        weekday: "long",
        day: "numeric",
        month: "long",
        year: "numeric",
    },
);

function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("open");
    document.getElementById("overlay").classList.toggle("show");
}

document.querySelectorAll(".sidebar-menu a").forEach((a) => {
    a.addEventListener("click", () => {
        if (window.innerWidth <= 768) toggleSidebar();
    });
});

//login script

const $ = (id) => document.getElementById(id);

$("toggle-pw").addEventListener("click", () => {
    const pw = $("password"),
        hidden = pw.type === "password";
    pw.type = hidden ? "text" : "password";
    $("toggle-pw").textContent = hidden ? "Hide" : "Show";
    $("toggle-pw").setAttribute(
        "aria-label",
        hidden ? "Hide password" : "Show password",
    );
});

$("login-form").addEventListener("submit", (e) => {
    e.preventDefault();
    const email = $("email").value.trim(),
        pw = $("password").value;
    let ok = true;
    ["email", "password"].forEach((f) => {
        $(f + "-error").textContent = "";
        $(f).classList.remove("invalid");
    });

    if (!/^\S+@\S+\.\S+$/.test(email)) {
        $("email-error").textContent = "Enter a valid email address.";
        $("email").classList.add("invalid");
        ok = false;
    }
    if (pw.length < 6) {
        $("password-error").textContent =
            "Password must be at least 6 characters.";
        $("password").classList.add("invalid");
        ok = false;
    }
    if (!ok) return;

    // Demo only: replace with a real login request, then redirect
    window.location.href = "admin-dashboard-green.html";
});


