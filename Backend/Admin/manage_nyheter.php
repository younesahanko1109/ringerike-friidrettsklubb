<h1>Administrer Nyheter</h1>

<form id="nyhetForm">
    <input type="text" id="title" placeholder="Tittel" required><br><br>
    <textarea id="content" placeholder="Innhold" required></textarea><br><br>
    <input type="text" id="image_url" placeholder="Bilde-URL"><br><br>
    <button type="submit">Legg til nyhet</button>
</form>

<h2>Eksisterende nyheter</h2>
<div id="nyheter"></div> <!-- 🛑 Denne er viktig!! -->


<script>
let nyheter = [];

// Hent eksisterende nyheter
async function hentNyheter() {
    try {
        const response = await fetch('hent_nyheter.php');


        if (!response.ok) {
            throw new Error('Fant ikke nyheter.json');
        }

        nyheter = await response.json();
        visNyheter();
    } catch (error) {
        console.error('Feil ved henting av nyheter:', error);
        nyheter = []; // Hvis feil, sett nyheter til tom liste
        visNyheter(); // Vis tom liste
    }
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
document.getElementById('nyhetForm').addEventListener('submit', leggTilNyhet);

// Funksjon for å legge til nyhet
async function leggTilNyhet(e) {
    e.preventDefault();

    const title = document.getElementById('title').value.trim();
    const content = document.getElementById('content').value.trim();
    const image_url = document.getElementById('image_url').value.trim();

    const nyhet = {
        title,
        content,
        image_url,
        created_at: new Date().toISOString()
    };

    nyheter.unshift(nyhet);
    await lagreNyheter();
    await hentNyheter(); // 🛑 VENT på hentNyheter etter lagring
    document.getElementById('nyhetForm').reset();
}

// Lagrer nyheter til server
async function lagreNyheter() {
    try {
        const response = await fetch('lagre_nyheter.php', {
            method: 'POST',
            body: JSON.stringify(nyheter),
            headers: {
                'Content-Type': 'application/json'
            }
        });

        const result = await response.json(); // 👈 les JSON-svaret fra serveren
        console.log('Svar fra server:', result); // 👈 vis svaret i Console
    } catch (error) {
        console.error('Feil ved lagring av nyheter:', error);
    }
}


// Slett nyhet
async function slettNyhet(index) {
    if (confirm('Er du sikker på at du vil slette denne nyheten?')) {
        nyheter.splice(index, 1);
        await lagreNyheter();
        await hentNyheter(); // 🛑 Husk await her også!
    }
}

// Rediger nyhet
function redigerNyhet(index) {
    const nyhet = nyheter[index];

    document.getElementById('title').value = nyhet.title;
    document.getElementById('content').value = nyhet.content;
    document.getElementById('image_url').value = nyhet.image_url;

    document.getElementById('nyhetForm').onsubmit = async (e) => {
        e.preventDefault();

        nyheter[index] = {
            title: document.getElementById('title').value.trim(),
            content: document.getElementById('content').value.trim(),
            image_url: document.getElementById('image_url').value.trim(),
            created_at: nyhet.created_at // Beholder gammel dato
        };

        await lagreNyheter();
        await hentNyheter();
        document.getElementById('nyhetForm').reset();

        // Tilbakestill til vanlig legg til nyhet igjen!
        document.getElementById('nyhetForm').onsubmit = leggTilNyhet;
    };
}

// Start
hentNyheter();
</script>