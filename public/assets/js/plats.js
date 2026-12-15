document.addEventListener("DOMContentLoaded", function () {
  const listePlats = document.getElementById("liste-plats");
  const recherche = document.getElementById("recherche");
  const categorie = document.getElementById("categorie");
  const tri = document.getElementById("tri");
  const nombrePlats = document.getElementById("nombre-plats");
  const messagePlats = document.getElementById("message-plats");

  if (!listePlats) {
    return;
  }

  let tousLesPlats = [];

  async function chargerPlats() {
    try {
      const reponse = await fetch("/plats/filtre");

      if (!reponse.ok) {
        throw new Error("Impossible de récupérer les plats.");
      }

      tousLesPlats = await reponse.json();

      appliquerFiltres();
    } catch (erreur) {
      console.error(erreur);

      messagePlats.textContent =
        "Une erreur est survenue lors du chargement des plats.";

      messagePlats.hidden = false;
    }
  }

  function appliquerFiltres() {
    const texte = recherche.value.trim().toLowerCase();
    const idCategorie = parseInt(categorie.value);
    const typeTri = tri.value;

    let platsFiltres = [...tousLesPlats];

    if (texte !== "") {
      platsFiltres = platsFiltres.filter(function (plat) {
        return plat.nom_plat.toLowerCase().includes(texte);
      });
    }

    if (idCategorie > 0) {
      platsFiltres = platsFiltres.filter(function (plat) {
        return parseInt(plat.id_categorie) === idCategorie;
      });
    }

    platsFiltres.sort(function (a, b) {
      switch (typeTri) {
        case "nom_desc":
          return b.nom_plat.localeCompare(a.nom_plat);

        case "prix_asc":
          return parseFloat(a.prix) - parseFloat(b.prix);

        case "prix_desc":
          return parseFloat(b.prix) - parseFloat(a.prix);

        default:
          return a.nom_plat.localeCompare(b.nom_plat);
      }
    });

    afficherPlats(platsFiltres);
  }

  function afficherPlats(plats) {
    listePlats.innerHTML = "";

    nombrePlats.textContent = plats.length + " plat(s) trouvé(s)";

    if (plats.length === 0) {
      messagePlats.textContent = "Aucun plat ne correspond à votre recherche.";

      messagePlats.hidden = false;

      return;
    }

    messagePlats.hidden = true;

    plats.forEach(function (plat) {
      const tr = document.createElement("tr");
      const a = document.createElement("a");

      a.textContent = plat.nom_plat;
      a.setAttribute('href', '/plat/modif/' + plat.id);

      const tdNom = document.createElement("td");
      tdNom.appendChild(a);

      const tdQuantite = document.createElement("td");
      tdQuantite.textContent = plat.quantite;

      const tdCategorie = document.createElement("td");
      tdCategorie.textContent = plat.nom_categorie;

      const tdPrix = document.createElement("td");
      tdPrix.classList.add("nombre");

      tdPrix.textContent = Number(plat.prix).toLocaleString("fr-FR");

      tr.appendChild(tdNom);
      tr.appendChild(tdQuantite);
      tr.appendChild(tdCategorie);
      tr.appendChild(tdPrix);

      listePlats.appendChild(tr);
    });
  }

  recherche.addEventListener("input", appliquerFiltres);

  categorie.addEventListener("change", appliquerFiltres);

  tri.addEventListener("change", appliquerFiltres);

  chargerPlats();
});
