<h1>Administrer Nyheter</h1>

<form id="nyhetForm">
    <input type="text" id="title" placeholder="Tittel" required><br><br>
    <textarea id="content" placeholder="Innhold" required></textarea><br><br>
    <input type="text" id="image_url" placeholder="Bilde-URL"><br><br>
    <button type="submit">Legg til nyhet</button>
</form>

<h2>Eksisterende nyheter</h2>
<div id="nyheter"></div>

<script>
let nyheter = [];

// Hent eksisterende nyheter
async function hentNyheter() {
    const response = await fetch('../../Frontend/nyheter.json');

    nyheter = await response.json();
    visNyheter();
}

// Vis nyhetene
function visNyheter() {
    let output = "";
    nyheter.forEach((nyhet, index) => {
        output += `
            <div style="border:1px solid #ccc; padding:10px; margin-bottom:15px;">
                <h2>${nyhet.title}</h2>
                <p><small>Publisert: ${new Date(nyhet.created_at).toLocaleDateString()}</small></p>
                ${nyhet.image_url ? `<img src="${nyhet.image_url}" alt="Nyhetsbilde" style="max-width:100%; height:auto;"><br><br>` : ""}
                <p>${nyhet.content.replace(/\n/g, '<br>')}</p>
                <button onclick="slettNyhet(${index})">🗑️ Slett</button>
                <button onclick="redigerNyhet(${index})">✏️ Rediger</button>
            </div>
        `;
    });
    document.getElementById("nyheter").innerHTML = output;
}

// Legg til nyhet
document.getElementById('nyhetForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const title = document.getElementById('title').value;
    const content = document.getElementById('content').value;
    const image_url = document.getElementById('image_url').value;

    const nyhet = {
        title: title,
        content: content,
        image_url: image_url,
        created_at: new Date().toISOString()
    };

    nyheter.unshift(nyhet); // Legg til først i lista
    await lagreNyheter();
    hentNyheter(); // Oppdater visning
    document.getElementById('nyhetForm').reset();
});

// Lagrer nyheter til server
async function lagreNyheter() {
    await fetch('../../Frontend/lagre_nyheter.php', {

        method: 'POST',
        body: JSON.stringify(nyheter),
        headers: {
            'Content-Type': 'application/json'
        }
    });
}

// Slett nyhet
async function slettNyhet(index) {
    if (confirm('Er du sikker på at du vil slette denne nyheten?')) {
        nyheter.splice(index, 1); // Fjern valgt nyhet
        await lagreNyheter();
        hentNyheter();
    }
}

// Rediger nyhet
function redigerNyhet(index) {
    const nyhet = nyheter[index];

    document.getElementById('title').value = nyhet.title;
    document.getElementById('content').value = nyhet.content;
    document.getElementById('image_url').value = nyhet.image_url;

    // Når admin klikker "Lagre", oppdater nyheten i listen
    document.getElementById('nyhetForm').onsubmit = async (e) => {
        e.preventDefault();

        nyheter[index] = {
            title: document.getElementById('title').value,
            content: document.getElementById('content').value,
            image_url: document.getElementById('image_url').value,
            created_at: nyhet.created_at // Beholder samme dato
        };

        await lagreNyheter();
        hentNyheter();
        document.getElementById('nyhetForm').reset();

        // Tilbakestill form event etter redigering
        document.getElementById('nyhetForm').onsubmit = leggTilNyhet;
    }
}

// Funksjon for å legge til nyhet (brukes etter redigering)
async function leggTilNyhet(e) {
    e.preventDefault();

    const title = document.getElementById('title').value;
    const content = document.getElementById('content').value;
    const image_url = document.getElementById('image_url').value;

    const nyhet = {
        title: title,
        content: content,
        image_url: image_url,
        created_at: new Date().toISOString()
    };

    nyheter.unshift(nyhet);
    await lagreNyheter();
    hentNyheter();
    document.getElementById('nyhetForm').reset();
}

hentNyheter(); // Start
</script>