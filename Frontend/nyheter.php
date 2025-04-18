<h1>Nyheter</h1>
<div id="nyheter"></div>

<script>
async function hentNyheter() {
    const response = await fetch('Frontend/nyheter.json');
    const nyheter = await response.json();

    let output = "";
    nyheter.forEach(nyhet => {
        output += `
            <div style="border:1px solid #ccc; padding:10px; margin-bottom:15px;">
                <h2>${nyhet.title}</h2>
                <p><small>Publisert: ${new Date(nyhet.created_at).toLocaleDateString()}</small></p>
                ${nyhet.image_url ? `<img src="${nyhet.image_url}" alt="Nyhetsbilde" style="max-width:100%; height:auto;"><br><br>` : ""}
                <p>${nyhet.content.replace(/\n/g, '<br>')}</p>
            </div>
        `;
    });

    document.getElementById("nyheter").innerHTML = output;
}

hentNyheter();
</script>