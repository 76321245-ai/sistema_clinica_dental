<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Laravel API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.11.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">

            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>

    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-GETapi-pacientes">
                                <a href="#endpoints-GETapi-pacientes">GET api/pacientes</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-pacientes">
                                <a href="#endpoints-POSTapi-pacientes">POST api/pacientes</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-pacientes--id-">
                                <a href="#endpoints-GETapi-pacientes--id-">GET api/pacientes/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-pacientes--id-">
                                <a href="#endpoints-PUTapi-pacientes--id-">PUT api/pacientes/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-pacientes--id-">
                                <a href="#endpoints-DELETEapi-pacientes--id-">DELETE api/pacientes/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-odontologos">
                                <a href="#endpoints-GETapi-odontologos">GET api/odontologos</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-odontologos">
                                <a href="#endpoints-POSTapi-odontologos">POST api/odontologos</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-odontologos--id-">
                                <a href="#endpoints-GETapi-odontologos--id-">GET api/odontologos/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-odontologos--id-">
                                <a href="#endpoints-PUTapi-odontologos--id-">PUT api/odontologos/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-odontologos--id-">
                                <a href="#endpoints-DELETEapi-odontologos--id-">DELETE api/odontologos/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-citas">
                                <a href="#endpoints-GETapi-citas">GET api/citas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-citas">
                                <a href="#endpoints-POSTapi-citas">POST api/citas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-citas--id-">
                                <a href="#endpoints-GETapi-citas--id-">GET api/citas/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-citas--id-">
                                <a href="#endpoints-PUTapi-citas--id-">PUT api/citas/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-citas--id-">
                                <a href="#endpoints-DELETEapi-citas--id-">DELETE api/citas/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-tratamientos">
                                <a href="#endpoints-GETapi-tratamientos">GET api/tratamientos</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-tratamientos">
                                <a href="#endpoints-POSTapi-tratamientos">POST api/tratamientos</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-tratamientos--id-">
                                <a href="#endpoints-GETapi-tratamientos--id-">GET api/tratamientos/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-tratamientos--id-">
                                <a href="#endpoints-PUTapi-tratamientos--id-">PUT api/tratamientos/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-tratamientos--id-">
                                <a href="#endpoints-DELETEapi-tratamientos--id-">DELETE api/tratamientos/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-pagos">
                                <a href="#endpoints-GETapi-pagos">GET api/pagos</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-pagos">
                                <a href="#endpoints-POSTapi-pagos">POST api/pagos</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-pagos--id-">
                                <a href="#endpoints-GETapi-pagos--id-">GET api/pagos/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-pagos--id-">
                                <a href="#endpoints-PUTapi-pagos--id-">PUT api/pagos/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-pagos--id-">
                                <a href="#endpoints-DELETEapi-pagos--id-">DELETE api/pagos/{id}</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: July 24, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://localhost</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="endpoints">Endpoints</h1>



                                <h2 id="endpoints-GETapi-pacientes">GET api/pacientes</h2>

<p>
</p>



<span id="example-requests-GETapi-pacientes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/pacientes" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/pacientes"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-pacientes">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;idpaciente&quot;: &quot;2001&quot;,
        &quot;nompaciente&quot;: &quot;Juan Torres&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;987654321&quot;,
        &quot;dni&quot;: 12345678,
        &quot;correo&quot;: &quot;juan.torres@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2002&quot;,
        &quot;nompaciente&quot;: &quot;Maria Quispe&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;988112233&quot;,
        &quot;dni&quot;: 23456789,
        &quot;correo&quot;: &quot;maria.quispe@yahoo.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2003&quot;,
        &quot;nompaciente&quot;: &quot;Carlos Soto&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;989223344&quot;,
        &quot;dni&quot;: 34567890,
        &quot;correo&quot;: &quot;carlos.soto@outlook.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2004&quot;,
        &quot;nompaciente&quot;: &quot;Lucia Ramos&quot;,
        &quot;direccion&quot;: &quot;Chupaca&quot;,
        &quot;telefono&quot;: &quot;987778899&quot;,
        &quot;dni&quot;: 45678901,
        &quot;correo&quot;: &quot;lucia.ramos@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2005&quot;,
        &quot;nompaciente&quot;: &quot;Pedro Mendoza&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;981112233&quot;,
        &quot;dni&quot;: 56789012,
        &quot;correo&quot;: &quot;pedro.mendoza@hotmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2006&quot;,
        &quot;nompaciente&quot;: &quot;Ana Paredes&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;982334455&quot;,
        &quot;dni&quot;: 67890123,
        &quot;correo&quot;: &quot;ana.paredes@live.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2007&quot;,
        &quot;nompaciente&quot;: &quot;Jose Vargas&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;983445566&quot;,
        &quot;dni&quot;: 78901234,
        &quot;correo&quot;: &quot;jose.vargas@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2008&quot;,
        &quot;nompaciente&quot;: &quot;Luisa Leon&quot;,
        &quot;direccion&quot;: &quot;Chupaca&quot;,
        &quot;telefono&quot;: &quot;984556677&quot;,
        &quot;dni&quot;: 89012345,
        &quot;correo&quot;: &quot;luisa.leon@yahoo.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2009&quot;,
        &quot;nompaciente&quot;: &quot;Diego Huaman&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;985667788&quot;,
        &quot;dni&quot;: 90123456,
        &quot;correo&quot;: &quot;diego.huaman@hotmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2010&quot;,
        &quot;nompaciente&quot;: &quot;Rosa Churata&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;986778899&quot;,
        &quot;dni&quot;: 91234567,
        &quot;correo&quot;: &quot;rosa.churata@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2011&quot;,
        &quot;nompaciente&quot;: &quot;Valeria Salazar&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;987123456&quot;,
        &quot;dni&quot;: 92345678,
        &quot;correo&quot;: &quot;valeria.salazar@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2012&quot;,
        &quot;nompaciente&quot;: &quot;Andres Huerta&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;988234567&quot;,
        &quot;dni&quot;: 93456789,
        &quot;correo&quot;: &quot;andres.huerta@yahoo.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2013&quot;,
        &quot;nompaciente&quot;: &quot;Camila Meza&quot;,
        &quot;direccion&quot;: &quot;Chupaca&quot;,
        &quot;telefono&quot;: &quot;989345678&quot;,
        &quot;dni&quot;: 94567890,
        &quot;correo&quot;: &quot;camila.meza@outlook.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2014&quot;,
        &quot;nompaciente&quot;: &quot;Sebastian Poma&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;987456789&quot;,
        &quot;dni&quot;: 95678901,
        &quot;correo&quot;: &quot;sebastian.poma@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2015&quot;,
        &quot;nompaciente&quot;: &quot;Daniela Cruz&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;988567890&quot;,
        &quot;dni&quot;: 96789012,
        &quot;correo&quot;: &quot;daniela.cruz@hotmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2016&quot;,
        &quot;nompaciente&quot;: &quot;Matias Rojas&quot;,
        &quot;direccion&quot;: &quot;Chupaca&quot;,
        &quot;telefono&quot;: &quot;989678901&quot;,
        &quot;dni&quot;: 97890123,
        &quot;correo&quot;: &quot;matias.rojas@live.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2017&quot;,
        &quot;nompaciente&quot;: &quot;Jimena Aguilar&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;987789012&quot;,
        &quot;dni&quot;: 98901234,
        &quot;correo&quot;: &quot;jimena.aguilar@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2018&quot;,
        &quot;nompaciente&quot;: &quot;Alejandro Paredes&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;988890123&quot;,
        &quot;dni&quot;: 99012345,
        &quot;correo&quot;: &quot;alejandro.paredes@yahoo.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2019&quot;,
        &quot;nompaciente&quot;: &quot;Lucero Mendoza&quot;,
        &quot;direccion&quot;: &quot;Chupaca&quot;,
        &quot;telefono&quot;: &quot;989901234&quot;,
        &quot;dni&quot;: 90123456,
        &quot;correo&quot;: &quot;lucero.mendoza@outlook.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2020&quot;,
        &quot;nompaciente&quot;: &quot;Renzo Gutierrez&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;987012345&quot;,
        &quot;dni&quot;: 91234567,
        &quot;correo&quot;: &quot;renzo.gutierrez@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2021&quot;,
        &quot;nompaciente&quot;: &quot;Fiorella Ramos&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;988123456&quot;,
        &quot;dni&quot;: 92345678,
        &quot;correo&quot;: &quot;fiorella.ramos@hotmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2022&quot;,
        &quot;nompaciente&quot;: &quot;Santiago Quispe&quot;,
        &quot;direccion&quot;: &quot;Chupaca&quot;,
        &quot;telefono&quot;: &quot;989234567&quot;,
        &quot;dni&quot;: 93456789,
        &quot;correo&quot;: &quot;santiago.quispe@live.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2023&quot;,
        &quot;nompaciente&quot;: &quot;Melany Torres&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;987345678&quot;,
        &quot;dni&quot;: 94567890,
        &quot;correo&quot;: &quot;melany.torres@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2024&quot;,
        &quot;nompaciente&quot;: &quot;Gonzalo Huam&aacute;n&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;988456789&quot;,
        &quot;dni&quot;: 95678901,
        &quot;correo&quot;: &quot;gonzalo.huaman@yahoo.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2025&quot;,
        &quot;nompaciente&quot;: &quot;Karla Villanueva&quot;,
        &quot;direccion&quot;: &quot;Chupaca&quot;,
        &quot;telefono&quot;: &quot;989567890&quot;,
        &quot;dni&quot;: 96789012,
        &quot;correo&quot;: &quot;karla.villanueva@outlook.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2026&quot;,
        &quot;nompaciente&quot;: &quot;Mauricio Le&oacute;n&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;987678901&quot;,
        &quot;dni&quot;: 97890123,
        &quot;correo&quot;: &quot;mauricio.leon@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2027&quot;,
        &quot;nompaciente&quot;: &quot;Claudia Vargas&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;988789012&quot;,
        &quot;dni&quot;: 98901234,
        &quot;correo&quot;: &quot;claudia.vargas@hotmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2028&quot;,
        &quot;nompaciente&quot;: &quot;Joel Ram&iacute;rez&quot;,
        &quot;direccion&quot;: &quot;Chupaca&quot;,
        &quot;telefono&quot;: &quot;989890123&quot;,
        &quot;dni&quot;: 99012345,
        &quot;correo&quot;: &quot;joel.ramirez@live.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2029&quot;,
        &quot;nompaciente&quot;: &quot;Tatiana Espinoza&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;987901234&quot;,
        &quot;dni&quot;: 90123456,
        &quot;correo&quot;: &quot;tatiana.espinoza@gmail.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2030&quot;,
        &quot;nompaciente&quot;: &quot;Iv&aacute;n C&aacute;rdenas&quot;,
        &quot;direccion&quot;: &quot;Chilca&quot;,
        &quot;telefono&quot;: &quot;988012345&quot;,
        &quot;dni&quot;: 91234567,
        &quot;correo&quot;: &quot;ivan.cardenas@yahoo.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2031&quot;,
        &quot;nompaciente&quot;: &quot;Naomi Luj&aacute;n&quot;,
        &quot;direccion&quot;: &quot;Chupaca&quot;,
        &quot;telefono&quot;: &quot;989123456&quot;,
        &quot;dni&quot;: 92345678,
        &quot;correo&quot;: &quot;naomi.lujan@outlook.com&quot;
    },
    {
        &quot;idpaciente&quot;: &quot;2032&quot;,
        &quot;nompaciente&quot;: &quot;Cristian Medina&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;987234567&quot;,
        &quot;dni&quot;: 93456789,
        &quot;correo&quot;: &quot;cristian.medina@gmail.com&quot;
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-pacientes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-pacientes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-pacientes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-pacientes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-pacientes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-pacientes" data-method="GET"
      data-path="api/pacientes"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-pacientes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-pacientes"
                    onclick="tryItOut('GETapi-pacientes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-pacientes"
                    onclick="cancelTryOut('GETapi-pacientes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-pacientes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/pacientes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-pacientes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-pacientes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-pacientes">POST api/pacientes</h2>

<p>
</p>



<span id="example-requests-POSTapi-pacientes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/pacientes" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"idpaciente\": 4326.41688,
    \"nompaciente\": \"m\",
    \"direccion\": \"i\",
    \"telefono\": \"y\",
    \"dni\": 4326.41688,
    \"correo\": \"m\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/pacientes"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "idpaciente": 4326.41688,
    "nompaciente": "m",
    "direccion": "i",
    "telefono": "y",
    "dni": 4326.41688,
    "correo": "m"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-pacientes">
</span>
<span id="execution-results-POSTapi-pacientes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-pacientes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-pacientes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-pacientes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-pacientes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-pacientes" data-method="POST"
      data-path="api/pacientes"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-pacientes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-pacientes"
                    onclick="tryItOut('POSTapi-pacientes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-pacientes"
                    onclick="cancelTryOut('POSTapi-pacientes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-pacientes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/pacientes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-pacientes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-pacientes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idpaciente</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="idpaciente"                data-endpoint="POSTapi-pacientes"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nompaciente</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nompaciente"                data-endpoint="POSTapi-pacientes"
               value="m"
               data-component="body">
    <br>
<p>Must not be greater than 40 characters. Example: <code>m</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>direccion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="direccion"                data-endpoint="POSTapi-pacientes"
               value="i"
               data-component="body">
    <br>
<p>Must not be greater than 40 characters. Example: <code>i</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>telefono</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="telefono"                data-endpoint="POSTapi-pacientes"
               value="y"
               data-component="body">
    <br>
<p>Must not be greater than 15 characters. Example: <code>y</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>dni</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="dni"                data-endpoint="POSTapi-pacientes"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>correo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="correo"                data-endpoint="POSTapi-pacientes"
               value="m"
               data-component="body">
    <br>
<p>Must be a valid email address. Must not be greater than 50 characters. Example: <code>m</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-pacientes--id-">GET api/pacientes/{id}</h2>

<p>
</p>



<span id="example-requests-GETapi-pacientes--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/pacientes/2001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/pacientes/2001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-pacientes--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;idpaciente&quot;: &quot;2001&quot;,
    &quot;nompaciente&quot;: &quot;Juan Torres&quot;,
    &quot;direccion&quot;: &quot;Tambo&quot;,
    &quot;telefono&quot;: &quot;987654321&quot;,
    &quot;dni&quot;: 12345678,
    &quot;correo&quot;: &quot;juan.torres@gmail.com&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-pacientes--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-pacientes--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-pacientes--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-pacientes--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-pacientes--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-pacientes--id-" data-method="GET"
      data-path="api/pacientes/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-pacientes--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-pacientes--id-"
                    onclick="tryItOut('GETapi-pacientes--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-pacientes--id-"
                    onclick="cancelTryOut('GETapi-pacientes--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-pacientes--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/pacientes/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-pacientes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-pacientes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-pacientes--id-"
               value="2001"
               data-component="url">
    <br>
<p>The ID of the paciente. Example: <code>2001</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-pacientes--id-">PUT api/pacientes/{id}</h2>

<p>
</p>



<span id="example-requests-PUTapi-pacientes--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/pacientes/2001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nompaciente\": \"b\",
    \"direccion\": \"n\",
    \"dni\": 4326.41688,
    \"correo\": \"m\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/pacientes/2001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nompaciente": "b",
    "direccion": "n",
    "dni": 4326.41688,
    "correo": "m"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-pacientes--id-">
</span>
<span id="execution-results-PUTapi-pacientes--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-pacientes--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-pacientes--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-pacientes--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-pacientes--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-pacientes--id-" data-method="PUT"
      data-path="api/pacientes/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-pacientes--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-pacientes--id-"
                    onclick="tryItOut('PUTapi-pacientes--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-pacientes--id-"
                    onclick="cancelTryOut('PUTapi-pacientes--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-pacientes--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/pacientes/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/pacientes/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-pacientes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-pacientes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-pacientes--id-"
               value="2001"
               data-component="url">
    <br>
<p>The ID of the paciente. Example: <code>2001</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nompaciente</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nompaciente"                data-endpoint="PUTapi-pacientes--id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 40 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>direccion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="direccion"                data-endpoint="PUTapi-pacientes--id-"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 40 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>telefono</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="telefono"                data-endpoint="PUTapi-pacientes--id-"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>dni</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="dni"                data-endpoint="PUTapi-pacientes--id-"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>correo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="correo"                data-endpoint="PUTapi-pacientes--id-"
               value="m"
               data-component="body">
    <br>
<p>Must be a valid email address. Must not be greater than 50 characters. Example: <code>m</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-pacientes--id-">DELETE api/pacientes/{id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-pacientes--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/pacientes/2001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/pacientes/2001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-pacientes--id-">
</span>
<span id="execution-results-DELETEapi-pacientes--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-pacientes--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-pacientes--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-pacientes--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-pacientes--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-pacientes--id-" data-method="DELETE"
      data-path="api/pacientes/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-pacientes--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-pacientes--id-"
                    onclick="tryItOut('DELETEapi-pacientes--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-pacientes--id-"
                    onclick="cancelTryOut('DELETEapi-pacientes--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-pacientes--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/pacientes/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-pacientes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-pacientes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-pacientes--id-"
               value="2001"
               data-component="url">
    <br>
<p>The ID of the paciente. Example: <code>2001</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-odontologos">GET api/odontologos</h2>

<p>
</p>



<span id="example-requests-GETapi-odontologos">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/odontologos" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/odontologos"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-odontologos">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;idodontologo&quot;: &quot;O001&quot;,
        &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
        &quot;especialidad&quot;: &quot;Limpieza general&quot;,
        &quot;telefono&quot;: &quot;901122334&quot;,
        &quot;tarifa&quot;: &quot;150&quot;
    },
    {
        &quot;idodontologo&quot;: &quot;O002&quot;,
        &quot;nomodontologo&quot;: &quot;Dr. Miguel Torres&quot;,
        &quot;especialidad&quot;: &quot;Tratamiento de caries&quot;,
        &quot;telefono&quot;: &quot;902233445&quot;,
        &quot;tarifa&quot;: &quot;180&quot;
    },
    {
        &quot;idodontologo&quot;: &quot;O003&quot;,
        &quot;nomodontologo&quot;: &quot;Dra. Cecilia Ruiz&quot;,
        &quot;especialidad&quot;: &quot;Colocacion de implante&quot;,
        &quot;telefono&quot;: &quot;903344556&quot;,
        &quot;tarifa&quot;: &quot;170&quot;
    },
    {
        &quot;idodontologo&quot;: &quot;O004&quot;,
        &quot;nomodontologo&quot;: &quot;Dr. Jorge Limon&quot;,
        &quot;especialidad&quot;: &quot;Blanqueamiento dental&quot;,
        &quot;telefono&quot;: &quot;904455667&quot;,
        &quot;tarifa&quot;: &quot;220&quot;
    },
    {
        &quot;idodontologo&quot;: &quot;O005&quot;,
        &quot;nomodontologo&quot;: &quot;Dra. Laura Castillo&quot;,
        &quot;especialidad&quot;: &quot;Tratamiento de encias&quot;,
        &quot;telefono&quot;: &quot;905566778&quot;,
        &quot;tarifa&quot;: &quot;200&quot;
    },
    {
        &quot;idodontologo&quot;: &quot;O006&quot;,
        &quot;nomodontologo&quot;: &quot;Dr. Andres Gamarra&quot;,
        &quot;especialidad&quot;: &quot;Extraccion de muela&quot;,
        &quot;telefono&quot;: &quot;906677889&quot;,
        &quot;tarifa&quot;: &quot;250&quot;
    },
    {
        &quot;idodontologo&quot;: &quot;O007&quot;,
        &quot;nomodontologo&quot;: &quot;Dra. Teresa Salas&quot;,
        &quot;especialidad&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
        &quot;telefono&quot;: &quot;907788990&quot;,
        &quot;tarifa&quot;: &quot;160&quot;
    },
    {
        &quot;idodontologo&quot;: &quot;O008&quot;,
        &quot;nomodontologo&quot;: &quot;Dr. Luis Villanueva&quot;,
        &quot;especialidad&quot;: &quot;Protesis parcial&quot;,
        &quot;telefono&quot;: &quot;908899001&quot;,
        &quot;tarifa&quot;: &quot;210&quot;
    },
    {
        &quot;idodontologo&quot;: &quot;O009&quot;,
        &quot;nomodontologo&quot;: &quot;Dra. Patricia Loayza&quot;,
        &quot;especialidad&quot;: &quot;Rehabilitacion total&quot;,
        &quot;telefono&quot;: &quot;909900112&quot;,
        &quot;tarifa&quot;: &quot;190&quot;
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-odontologos" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-odontologos"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-odontologos"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-odontologos" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-odontologos">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-odontologos" data-method="GET"
      data-path="api/odontologos"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-odontologos', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-odontologos"
                    onclick="tryItOut('GETapi-odontologos');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-odontologos"
                    onclick="cancelTryOut('GETapi-odontologos');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-odontologos"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/odontologos</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-odontologos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-odontologos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-odontologos">POST api/odontologos</h2>

<p>
</p>



<span id="example-requests-POSTapi-odontologos">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/odontologos" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"idodontologo\": \"bngz\",
    \"nomodontologo\": \"m\",
    \"especialidad\": \"i\",
    \"telefono\": \"y\",
    \"tarifa\": 4326.41688
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/odontologos"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "idodontologo": "bngz",
    "nomodontologo": "m",
    "especialidad": "i",
    "telefono": "y",
    "tarifa": 4326.41688
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-odontologos">
</span>
<span id="execution-results-POSTapi-odontologos" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-odontologos"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-odontologos"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-odontologos" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-odontologos">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-odontologos" data-method="POST"
      data-path="api/odontologos"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-odontologos', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-odontologos"
                    onclick="tryItOut('POSTapi-odontologos');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-odontologos"
                    onclick="cancelTryOut('POSTapi-odontologos');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-odontologos"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/odontologos</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-odontologos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-odontologos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idodontologo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="idodontologo"                data-endpoint="POSTapi-odontologos"
               value="bngz"
               data-component="body">
    <br>
<p>Must not be greater than 4 characters. Example: <code>bngz</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nomodontologo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nomodontologo"                data-endpoint="POSTapi-odontologos"
               value="m"
               data-component="body">
    <br>
<p>Must not be greater than 40 characters. Example: <code>m</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>especialidad</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="especialidad"                data-endpoint="POSTapi-odontologos"
               value="i"
               data-component="body">
    <br>
<p>Must not be greater than 40 characters. Example: <code>i</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>telefono</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="telefono"                data-endpoint="POSTapi-odontologos"
               value="y"
               data-component="body">
    <br>
<p>Must not be greater than 15 characters. Example: <code>y</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tarifa</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tarifa"                data-endpoint="POSTapi-odontologos"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-odontologos--id-">GET api/odontologos/{id}</h2>

<p>
</p>



<span id="example-requests-GETapi-odontologos--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/odontologos/O001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/odontologos/O001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-odontologos--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;idodontologo&quot;: &quot;O001&quot;,
    &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
    &quot;especialidad&quot;: &quot;Limpieza general&quot;,
    &quot;telefono&quot;: &quot;901122334&quot;,
    &quot;tarifa&quot;: &quot;150&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-odontologos--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-odontologos--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-odontologos--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-odontologos--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-odontologos--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-odontologos--id-" data-method="GET"
      data-path="api/odontologos/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-odontologos--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-odontologos--id-"
                    onclick="tryItOut('GETapi-odontologos--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-odontologos--id-"
                    onclick="cancelTryOut('GETapi-odontologos--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-odontologos--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/odontologos/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-odontologos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-odontologos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-odontologos--id-"
               value="O001"
               data-component="url">
    <br>
<p>The ID of the odontologo. Example: <code>O001</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-odontologos--id-">PUT api/odontologos/{id}</h2>

<p>
</p>



<span id="example-requests-PUTapi-odontologos--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/odontologos/O001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nomodontologo\": \"b\",
    \"especialidad\": \"n\",
    \"telefono\": \"g\",
    \"tarifa\": 4326.41688
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/odontologos/O001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nomodontologo": "b",
    "especialidad": "n",
    "telefono": "g",
    "tarifa": 4326.41688
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-odontologos--id-">
</span>
<span id="execution-results-PUTapi-odontologos--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-odontologos--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-odontologos--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-odontologos--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-odontologos--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-odontologos--id-" data-method="PUT"
      data-path="api/odontologos/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-odontologos--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-odontologos--id-"
                    onclick="tryItOut('PUTapi-odontologos--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-odontologos--id-"
                    onclick="cancelTryOut('PUTapi-odontologos--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-odontologos--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/odontologos/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/odontologos/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-odontologos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-odontologos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-odontologos--id-"
               value="O001"
               data-component="url">
    <br>
<p>The ID of the odontologo. Example: <code>O001</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nomodontologo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nomodontologo"                data-endpoint="PUTapi-odontologos--id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 40 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>especialidad</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="especialidad"                data-endpoint="PUTapi-odontologos--id-"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 40 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>telefono</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="telefono"                data-endpoint="PUTapi-odontologos--id-"
               value="g"
               data-component="body">
    <br>
<p>Must not be greater than 15 characters. Example: <code>g</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tarifa</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tarifa"                data-endpoint="PUTapi-odontologos--id-"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-odontologos--id-">DELETE api/odontologos/{id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-odontologos--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/odontologos/O001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/odontologos/O001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-odontologos--id-">
</span>
<span id="execution-results-DELETEapi-odontologos--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-odontologos--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-odontologos--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-odontologos--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-odontologos--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-odontologos--id-" data-method="DELETE"
      data-path="api/odontologos/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-odontologos--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-odontologos--id-"
                    onclick="tryItOut('DELETEapi-odontologos--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-odontologos--id-"
                    onclick="cancelTryOut('DELETEapi-odontologos--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-odontologos--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/odontologos/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-odontologos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-odontologos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-odontologos--id-"
               value="O001"
               data-component="url">
    <br>
<p>The ID of the odontologo. Example: <code>O001</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-citas">GET api/citas</h2>

<p>
</p>



<span id="example-requests-GETapi-citas">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/citas" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/citas"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-citas">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;idcita&quot;: &quot;C001&quot;,
        &quot;idodontologo&quot;: &quot;O001&quot;,
        &quot;idpaciente&quot;: &quot;2001&quot;,
        &quot;fecha&quot;: &quot;2025-01-10&quot;,
        &quot;hora&quot;: &quot;09:00:00&quot;,
        &quot;motivo&quot;: &quot;Limpieza general&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2001&quot;,
            &quot;nompaciente&quot;: &quot;Juan Torres&quot;,
            &quot;direccion&quot;: &quot;Tambo&quot;,
            &quot;telefono&quot;: &quot;987654321&quot;,
            &quot;dni&quot;: 12345678,
            &quot;correo&quot;: &quot;juan.torres@gmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O001&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
            &quot;especialidad&quot;: &quot;Limpieza general&quot;,
            &quot;telefono&quot;: &quot;901122334&quot;,
            &quot;tarifa&quot;: &quot;150&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C002&quot;,
        &quot;idodontologo&quot;: &quot;O002&quot;,
        &quot;idpaciente&quot;: &quot;2002&quot;,
        &quot;fecha&quot;: &quot;2025-01-01&quot;,
        &quot;hora&quot;: &quot;10:00:00&quot;,
        &quot;motivo&quot;: &quot;Tratamiento de caries&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2002&quot;,
            &quot;nompaciente&quot;: &quot;Maria Quispe&quot;,
            &quot;direccion&quot;: &quot;Chilca&quot;,
            &quot;telefono&quot;: &quot;988112233&quot;,
            &quot;dni&quot;: 23456789,
            &quot;correo&quot;: &quot;maria.quispe@yahoo.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O002&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Miguel Torres&quot;,
            &quot;especialidad&quot;: &quot;Tratamiento de caries&quot;,
            &quot;telefono&quot;: &quot;902233445&quot;,
            &quot;tarifa&quot;: &quot;180&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C003&quot;,
        &quot;idodontologo&quot;: &quot;O003&quot;,
        &quot;idpaciente&quot;: &quot;2003&quot;,
        &quot;fecha&quot;: &quot;2025-01-21&quot;,
        &quot;hora&quot;: &quot;11:00:00&quot;,
        &quot;motivo&quot;: &quot;Colocacion de implante&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2003&quot;,
            &quot;nompaciente&quot;: &quot;Carlos Soto&quot;,
            &quot;direccion&quot;: &quot;Tambo&quot;,
            &quot;telefono&quot;: &quot;989223344&quot;,
            &quot;dni&quot;: 34567890,
            &quot;correo&quot;: &quot;carlos.soto@outlook.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O003&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Cecilia Ruiz&quot;,
            &quot;especialidad&quot;: &quot;Colocacion de implante&quot;,
            &quot;telefono&quot;: &quot;903344556&quot;,
            &quot;tarifa&quot;: &quot;170&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C004&quot;,
        &quot;idodontologo&quot;: &quot;O004&quot;,
        &quot;idpaciente&quot;: &quot;2004&quot;,
        &quot;fecha&quot;: &quot;2025-01-23&quot;,
        &quot;hora&quot;: &quot;12:00:00&quot;,
        &quot;motivo&quot;: &quot;Blanqueamiento dental&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2004&quot;,
            &quot;nompaciente&quot;: &quot;Lucia Ramos&quot;,
            &quot;direccion&quot;: &quot;Chupaca&quot;,
            &quot;telefono&quot;: &quot;987778899&quot;,
            &quot;dni&quot;: 45678901,
            &quot;correo&quot;: &quot;lucia.ramos@gmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O004&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Jorge Limon&quot;,
            &quot;especialidad&quot;: &quot;Blanqueamiento dental&quot;,
            &quot;telefono&quot;: &quot;904455667&quot;,
            &quot;tarifa&quot;: &quot;220&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C005&quot;,
        &quot;idodontologo&quot;: &quot;O005&quot;,
        &quot;idpaciente&quot;: &quot;2005&quot;,
        &quot;fecha&quot;: &quot;2025-02-14&quot;,
        &quot;hora&quot;: &quot;13:00:00&quot;,
        &quot;motivo&quot;: &quot;Tratamiento de encias&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2005&quot;,
            &quot;nompaciente&quot;: &quot;Pedro Mendoza&quot;,
            &quot;direccion&quot;: &quot;Chilca&quot;,
            &quot;telefono&quot;: &quot;981112233&quot;,
            &quot;dni&quot;: 56789012,
            &quot;correo&quot;: &quot;pedro.mendoza@hotmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O005&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Laura Castillo&quot;,
            &quot;especialidad&quot;: &quot;Tratamiento de encias&quot;,
            &quot;telefono&quot;: &quot;905566778&quot;,
            &quot;tarifa&quot;: &quot;200&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C006&quot;,
        &quot;idodontologo&quot;: &quot;O006&quot;,
        &quot;idpaciente&quot;: &quot;2006&quot;,
        &quot;fecha&quot;: &quot;2025-02-15&quot;,
        &quot;hora&quot;: &quot;14:00:00&quot;,
        &quot;motivo&quot;: &quot;Extraccion de muela&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2006&quot;,
            &quot;nompaciente&quot;: &quot;Ana Paredes&quot;,
            &quot;direccion&quot;: &quot;Tambo&quot;,
            &quot;telefono&quot;: &quot;982334455&quot;,
            &quot;dni&quot;: 67890123,
            &quot;correo&quot;: &quot;ana.paredes@live.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O006&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Andres Gamarra&quot;,
            &quot;especialidad&quot;: &quot;Extraccion de muela&quot;,
            &quot;telefono&quot;: &quot;906677889&quot;,
            &quot;tarifa&quot;: &quot;250&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C007&quot;,
        &quot;idodontologo&quot;: &quot;O007&quot;,
        &quot;idpaciente&quot;: &quot;2007&quot;,
        &quot;fecha&quot;: &quot;2025-03-06&quot;,
        &quot;hora&quot;: &quot;15:00:00&quot;,
        &quot;motivo&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
        &quot;estado&quot;: &quot;pendiente&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2007&quot;,
            &quot;nompaciente&quot;: &quot;Jose Vargas&quot;,
            &quot;direccion&quot;: &quot;Chilca&quot;,
            &quot;telefono&quot;: &quot;983445566&quot;,
            &quot;dni&quot;: 78901234,
            &quot;correo&quot;: &quot;jose.vargas@gmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O007&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Teresa Salas&quot;,
            &quot;especialidad&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
            &quot;telefono&quot;: &quot;907788990&quot;,
            &quot;tarifa&quot;: &quot;160&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C008&quot;,
        &quot;idodontologo&quot;: &quot;O008&quot;,
        &quot;idpaciente&quot;: &quot;2008&quot;,
        &quot;fecha&quot;: &quot;2025-03-17&quot;,
        &quot;hora&quot;: &quot;16:00:00&quot;,
        &quot;motivo&quot;: &quot;Protesis parcial&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2008&quot;,
            &quot;nompaciente&quot;: &quot;Luisa Leon&quot;,
            &quot;direccion&quot;: &quot;Chupaca&quot;,
            &quot;telefono&quot;: &quot;984556677&quot;,
            &quot;dni&quot;: 89012345,
            &quot;correo&quot;: &quot;luisa.leon@yahoo.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O008&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Luis Villanueva&quot;,
            &quot;especialidad&quot;: &quot;Protesis parcial&quot;,
            &quot;telefono&quot;: &quot;908899001&quot;,
            &quot;tarifa&quot;: &quot;210&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C009&quot;,
        &quot;idodontologo&quot;: &quot;O009&quot;,
        &quot;idpaciente&quot;: &quot;2009&quot;,
        &quot;fecha&quot;: &quot;2025-03-28&quot;,
        &quot;hora&quot;: &quot;17:00:00&quot;,
        &quot;motivo&quot;: &quot;Rehabilitacion total&quot;,
        &quot;estado&quot;: &quot;pendiente&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2009&quot;,
            &quot;nompaciente&quot;: &quot;Diego Huaman&quot;,
            &quot;direccion&quot;: &quot;Tambo&quot;,
            &quot;telefono&quot;: &quot;985667788&quot;,
            &quot;dni&quot;: 90123456,
            &quot;correo&quot;: &quot;diego.huaman@hotmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O009&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Patricia Loayza&quot;,
            &quot;especialidad&quot;: &quot;Rehabilitacion total&quot;,
            &quot;telefono&quot;: &quot;909900112&quot;,
            &quot;tarifa&quot;: &quot;190&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C010&quot;,
        &quot;idodontologo&quot;: &quot;O001&quot;,
        &quot;idpaciente&quot;: &quot;2010&quot;,
        &quot;fecha&quot;: &quot;2025-04-10&quot;,
        &quot;hora&quot;: &quot;18:00:00&quot;,
        &quot;motivo&quot;: &quot;Limpieza general&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2010&quot;,
            &quot;nompaciente&quot;: &quot;Rosa Churata&quot;,
            &quot;direccion&quot;: &quot;Chilca&quot;,
            &quot;telefono&quot;: &quot;986778899&quot;,
            &quot;dni&quot;: 91234567,
            &quot;correo&quot;: &quot;rosa.churata@gmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O001&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
            &quot;especialidad&quot;: &quot;Limpieza general&quot;,
            &quot;telefono&quot;: &quot;901122334&quot;,
            &quot;tarifa&quot;: &quot;150&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C011&quot;,
        &quot;idodontologo&quot;: &quot;O001&quot;,
        &quot;idpaciente&quot;: &quot;2011&quot;,
        &quot;fecha&quot;: &quot;2025-04-15&quot;,
        &quot;hora&quot;: &quot;08:00:00&quot;,
        &quot;motivo&quot;: &quot;Limpieza general&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2011&quot;,
            &quot;nompaciente&quot;: &quot;Valeria Salazar&quot;,
            &quot;direccion&quot;: &quot;Tambo&quot;,
            &quot;telefono&quot;: &quot;987123456&quot;,
            &quot;dni&quot;: 92345678,
            &quot;correo&quot;: &quot;valeria.salazar@gmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O001&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
            &quot;especialidad&quot;: &quot;Limpieza general&quot;,
            &quot;telefono&quot;: &quot;901122334&quot;,
            &quot;tarifa&quot;: &quot;150&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C012&quot;,
        &quot;idodontologo&quot;: &quot;O002&quot;,
        &quot;idpaciente&quot;: &quot;2012&quot;,
        &quot;fecha&quot;: &quot;2025-04-16&quot;,
        &quot;hora&quot;: &quot;09:00:00&quot;,
        &quot;motivo&quot;: &quot;Tratamiento de caries&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2012&quot;,
            &quot;nompaciente&quot;: &quot;Andres Huerta&quot;,
            &quot;direccion&quot;: &quot;Chilca&quot;,
            &quot;telefono&quot;: &quot;988234567&quot;,
            &quot;dni&quot;: 93456789,
            &quot;correo&quot;: &quot;andres.huerta@yahoo.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O002&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Miguel Torres&quot;,
            &quot;especialidad&quot;: &quot;Tratamiento de caries&quot;,
            &quot;telefono&quot;: &quot;902233445&quot;,
            &quot;tarifa&quot;: &quot;180&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C013&quot;,
        &quot;idodontologo&quot;: &quot;O003&quot;,
        &quot;idpaciente&quot;: &quot;2013&quot;,
        &quot;fecha&quot;: &quot;2025-04-17&quot;,
        &quot;hora&quot;: &quot;10:00:00&quot;,
        &quot;motivo&quot;: &quot;Colocacion de implante&quot;,
        &quot;estado&quot;: &quot;pendiente&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2013&quot;,
            &quot;nompaciente&quot;: &quot;Camila Meza&quot;,
            &quot;direccion&quot;: &quot;Chupaca&quot;,
            &quot;telefono&quot;: &quot;989345678&quot;,
            &quot;dni&quot;: 94567890,
            &quot;correo&quot;: &quot;camila.meza@outlook.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O003&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Cecilia Ruiz&quot;,
            &quot;especialidad&quot;: &quot;Colocacion de implante&quot;,
            &quot;telefono&quot;: &quot;903344556&quot;,
            &quot;tarifa&quot;: &quot;170&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C014&quot;,
        &quot;idodontologo&quot;: &quot;O004&quot;,
        &quot;idpaciente&quot;: &quot;2014&quot;,
        &quot;fecha&quot;: &quot;2025-04-18&quot;,
        &quot;hora&quot;: &quot;11:00:00&quot;,
        &quot;motivo&quot;: &quot;Blanqueamiento dental&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2014&quot;,
            &quot;nompaciente&quot;: &quot;Sebastian Poma&quot;,
            &quot;direccion&quot;: &quot;Tambo&quot;,
            &quot;telefono&quot;: &quot;987456789&quot;,
            &quot;dni&quot;: 95678901,
            &quot;correo&quot;: &quot;sebastian.poma@gmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O004&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Jorge Limon&quot;,
            &quot;especialidad&quot;: &quot;Blanqueamiento dental&quot;,
            &quot;telefono&quot;: &quot;904455667&quot;,
            &quot;tarifa&quot;: &quot;220&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C015&quot;,
        &quot;idodontologo&quot;: &quot;O005&quot;,
        &quot;idpaciente&quot;: &quot;2015&quot;,
        &quot;fecha&quot;: &quot;2025-04-19&quot;,
        &quot;hora&quot;: &quot;12:00:00&quot;,
        &quot;motivo&quot;: &quot;Tratamiento de encias&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2015&quot;,
            &quot;nompaciente&quot;: &quot;Daniela Cruz&quot;,
            &quot;direccion&quot;: &quot;Chilca&quot;,
            &quot;telefono&quot;: &quot;988567890&quot;,
            &quot;dni&quot;: 96789012,
            &quot;correo&quot;: &quot;daniela.cruz@hotmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O005&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Laura Castillo&quot;,
            &quot;especialidad&quot;: &quot;Tratamiento de encias&quot;,
            &quot;telefono&quot;: &quot;905566778&quot;,
            &quot;tarifa&quot;: &quot;200&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C016&quot;,
        &quot;idodontologo&quot;: &quot;O006&quot;,
        &quot;idpaciente&quot;: &quot;2016&quot;,
        &quot;fecha&quot;: &quot;2025-04-20&quot;,
        &quot;hora&quot;: &quot;13:00:00&quot;,
        &quot;motivo&quot;: &quot;Extraccion de muela&quot;,
        &quot;estado&quot;: &quot;pendiente&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2016&quot;,
            &quot;nompaciente&quot;: &quot;Matias Rojas&quot;,
            &quot;direccion&quot;: &quot;Chupaca&quot;,
            &quot;telefono&quot;: &quot;989678901&quot;,
            &quot;dni&quot;: 97890123,
            &quot;correo&quot;: &quot;matias.rojas@live.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O006&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Andres Gamarra&quot;,
            &quot;especialidad&quot;: &quot;Extraccion de muela&quot;,
            &quot;telefono&quot;: &quot;906677889&quot;,
            &quot;tarifa&quot;: &quot;250&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C017&quot;,
        &quot;idodontologo&quot;: &quot;O007&quot;,
        &quot;idpaciente&quot;: &quot;2017&quot;,
        &quot;fecha&quot;: &quot;2025-04-21&quot;,
        &quot;hora&quot;: &quot;14:00:00&quot;,
        &quot;motivo&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2017&quot;,
            &quot;nompaciente&quot;: &quot;Jimena Aguilar&quot;,
            &quot;direccion&quot;: &quot;Tambo&quot;,
            &quot;telefono&quot;: &quot;987789012&quot;,
            &quot;dni&quot;: 98901234,
            &quot;correo&quot;: &quot;jimena.aguilar@gmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O007&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Teresa Salas&quot;,
            &quot;especialidad&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
            &quot;telefono&quot;: &quot;907788990&quot;,
            &quot;tarifa&quot;: &quot;160&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C018&quot;,
        &quot;idodontologo&quot;: &quot;O008&quot;,
        &quot;idpaciente&quot;: &quot;2018&quot;,
        &quot;fecha&quot;: &quot;2025-04-22&quot;,
        &quot;hora&quot;: &quot;15:00:00&quot;,
        &quot;motivo&quot;: &quot;Protesis parcial&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2018&quot;,
            &quot;nompaciente&quot;: &quot;Alejandro Paredes&quot;,
            &quot;direccion&quot;: &quot;Chilca&quot;,
            &quot;telefono&quot;: &quot;988890123&quot;,
            &quot;dni&quot;: 99012345,
            &quot;correo&quot;: &quot;alejandro.paredes@yahoo.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O008&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Luis Villanueva&quot;,
            &quot;especialidad&quot;: &quot;Protesis parcial&quot;,
            &quot;telefono&quot;: &quot;908899001&quot;,
            &quot;tarifa&quot;: &quot;210&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C019&quot;,
        &quot;idodontologo&quot;: &quot;O009&quot;,
        &quot;idpaciente&quot;: &quot;2019&quot;,
        &quot;fecha&quot;: &quot;2025-04-23&quot;,
        &quot;hora&quot;: &quot;16:00:00&quot;,
        &quot;motivo&quot;: &quot;Rehabilitacion total&quot;,
        &quot;estado&quot;: &quot;pendiente&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2019&quot;,
            &quot;nompaciente&quot;: &quot;Lucero Mendoza&quot;,
            &quot;direccion&quot;: &quot;Chupaca&quot;,
            &quot;telefono&quot;: &quot;989901234&quot;,
            &quot;dni&quot;: 90123456,
            &quot;correo&quot;: &quot;lucero.mendoza@outlook.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O009&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Patricia Loayza&quot;,
            &quot;especialidad&quot;: &quot;Rehabilitacion total&quot;,
            &quot;telefono&quot;: &quot;909900112&quot;,
            &quot;tarifa&quot;: &quot;190&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C020&quot;,
        &quot;idodontologo&quot;: &quot;O009&quot;,
        &quot;idpaciente&quot;: &quot;2020&quot;,
        &quot;fecha&quot;: &quot;2025-04-24&quot;,
        &quot;hora&quot;: &quot;17:00:00&quot;,
        &quot;motivo&quot;: &quot;Rehabilitacion total&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2020&quot;,
            &quot;nompaciente&quot;: &quot;Renzo Gutierrez&quot;,
            &quot;direccion&quot;: &quot;Tambo&quot;,
            &quot;telefono&quot;: &quot;987012345&quot;,
            &quot;dni&quot;: 91234567,
            &quot;correo&quot;: &quot;renzo.gutierrez@gmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O009&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Patricia Loayza&quot;,
            &quot;especialidad&quot;: &quot;Rehabilitacion total&quot;,
            &quot;telefono&quot;: &quot;909900112&quot;,
            &quot;tarifa&quot;: &quot;190&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C021&quot;,
        &quot;idodontologo&quot;: &quot;O001&quot;,
        &quot;idpaciente&quot;: &quot;2021&quot;,
        &quot;fecha&quot;: &quot;2025-04-25&quot;,
        &quot;hora&quot;: &quot;08:30:00&quot;,
        &quot;motivo&quot;: &quot;Limpieza general&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2021&quot;,
            &quot;nompaciente&quot;: &quot;Fiorella Ramos&quot;,
            &quot;direccion&quot;: &quot;Chilca&quot;,
            &quot;telefono&quot;: &quot;988123456&quot;,
            &quot;dni&quot;: 92345678,
            &quot;correo&quot;: &quot;fiorella.ramos@hotmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O001&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
            &quot;especialidad&quot;: &quot;Limpieza general&quot;,
            &quot;telefono&quot;: &quot;901122334&quot;,
            &quot;tarifa&quot;: &quot;150&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C022&quot;,
        &quot;idodontologo&quot;: &quot;O002&quot;,
        &quot;idpaciente&quot;: &quot;2022&quot;,
        &quot;fecha&quot;: &quot;2025-04-26&quot;,
        &quot;hora&quot;: &quot;09:30:00&quot;,
        &quot;motivo&quot;: &quot;Tratamiento de caries&quot;,
        &quot;estado&quot;: &quot;pendiente&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2022&quot;,
            &quot;nompaciente&quot;: &quot;Santiago Quispe&quot;,
            &quot;direccion&quot;: &quot;Chupaca&quot;,
            &quot;telefono&quot;: &quot;989234567&quot;,
            &quot;dni&quot;: 93456789,
            &quot;correo&quot;: &quot;santiago.quispe@live.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O002&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Miguel Torres&quot;,
            &quot;especialidad&quot;: &quot;Tratamiento de caries&quot;,
            &quot;telefono&quot;: &quot;902233445&quot;,
            &quot;tarifa&quot;: &quot;180&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C023&quot;,
        &quot;idodontologo&quot;: &quot;O003&quot;,
        &quot;idpaciente&quot;: &quot;2023&quot;,
        &quot;fecha&quot;: &quot;2025-04-27&quot;,
        &quot;hora&quot;: &quot;10:30:00&quot;,
        &quot;motivo&quot;: &quot;Colocacion de implante&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2023&quot;,
            &quot;nompaciente&quot;: &quot;Melany Torres&quot;,
            &quot;direccion&quot;: &quot;Tambo&quot;,
            &quot;telefono&quot;: &quot;987345678&quot;,
            &quot;dni&quot;: 94567890,
            &quot;correo&quot;: &quot;melany.torres@gmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O003&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Cecilia Ruiz&quot;,
            &quot;especialidad&quot;: &quot;Colocacion de implante&quot;,
            &quot;telefono&quot;: &quot;903344556&quot;,
            &quot;tarifa&quot;: &quot;170&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C024&quot;,
        &quot;idodontologo&quot;: &quot;O004&quot;,
        &quot;idpaciente&quot;: &quot;2024&quot;,
        &quot;fecha&quot;: &quot;2025-04-28&quot;,
        &quot;hora&quot;: &quot;11:30:00&quot;,
        &quot;motivo&quot;: &quot;Blanqueamiento dental&quot;,
        &quot;estado&quot;: &quot;pendiente&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2024&quot;,
            &quot;nompaciente&quot;: &quot;Gonzalo Huam&aacute;n&quot;,
            &quot;direccion&quot;: &quot;Chilca&quot;,
            &quot;telefono&quot;: &quot;988456789&quot;,
            &quot;dni&quot;: 95678901,
            &quot;correo&quot;: &quot;gonzalo.huaman@yahoo.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O004&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Jorge Limon&quot;,
            &quot;especialidad&quot;: &quot;Blanqueamiento dental&quot;,
            &quot;telefono&quot;: &quot;904455667&quot;,
            &quot;tarifa&quot;: &quot;220&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C025&quot;,
        &quot;idodontologo&quot;: &quot;O005&quot;,
        &quot;idpaciente&quot;: &quot;2025&quot;,
        &quot;fecha&quot;: &quot;2025-04-29&quot;,
        &quot;hora&quot;: &quot;12:30:00&quot;,
        &quot;motivo&quot;: &quot;Tratamiento de encias&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2025&quot;,
            &quot;nompaciente&quot;: &quot;Karla Villanueva&quot;,
            &quot;direccion&quot;: &quot;Chupaca&quot;,
            &quot;telefono&quot;: &quot;989567890&quot;,
            &quot;dni&quot;: 96789012,
            &quot;correo&quot;: &quot;karla.villanueva@outlook.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O005&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Laura Castillo&quot;,
            &quot;especialidad&quot;: &quot;Tratamiento de encias&quot;,
            &quot;telefono&quot;: &quot;905566778&quot;,
            &quot;tarifa&quot;: &quot;200&quot;
        }
    },
    {
        &quot;idcita&quot;: &quot;C051&quot;,
        &quot;idodontologo&quot;: &quot;O004&quot;,
        &quot;idpaciente&quot;: &quot;2005&quot;,
        &quot;fecha&quot;: &quot;2026-04-12&quot;,
        &quot;hora&quot;: &quot;17:26:00&quot;,
        &quot;motivo&quot;: &quot;wrgdf&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2005&quot;,
            &quot;nompaciente&quot;: &quot;Pedro Mendoza&quot;,
            &quot;direccion&quot;: &quot;Chilca&quot;,
            &quot;telefono&quot;: &quot;981112233&quot;,
            &quot;dni&quot;: 56789012,
            &quot;correo&quot;: &quot;pedro.mendoza@hotmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O004&quot;,
            &quot;nomodontologo&quot;: &quot;Dr. Jorge Limon&quot;,
            &quot;especialidad&quot;: &quot;Blanqueamiento dental&quot;,
            &quot;telefono&quot;: &quot;904455667&quot;,
            &quot;tarifa&quot;: &quot;220&quot;
        }
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-citas" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-citas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-citas"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-citas" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-citas">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-citas" data-method="GET"
      data-path="api/citas"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-citas', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-citas"
                    onclick="tryItOut('GETapi-citas');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-citas"
                    onclick="cancelTryOut('GETapi-citas');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-citas"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/citas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-citas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-citas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-citas">POST api/citas</h2>

<p>
</p>



<span id="example-requests-POSTapi-citas">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/citas" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"idcita\": \"bngz\",
    \"idodontologo\": \"miyv\",
    \"idpaciente\": 4326.41688,
    \"fecha\": \"2026-07-24T19:27:56\",
    \"hora\": \"architecto\",
    \"motivo\": \"n\",
    \"estado\": \"gzmiyvdljnikhway\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/citas"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "idcita": "bngz",
    "idodontologo": "miyv",
    "idpaciente": 4326.41688,
    "fecha": "2026-07-24T19:27:56",
    "hora": "architecto",
    "motivo": "n",
    "estado": "gzmiyvdljnikhway"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-citas">
</span>
<span id="execution-results-POSTapi-citas" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-citas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-citas"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-citas" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-citas">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-citas" data-method="POST"
      data-path="api/citas"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-citas', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-citas"
                    onclick="tryItOut('POSTapi-citas');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-citas"
                    onclick="cancelTryOut('POSTapi-citas');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-citas"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/citas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-citas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-citas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idcita</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="idcita"                data-endpoint="POSTapi-citas"
               value="bngz"
               data-component="body">
    <br>
<p>Must not be greater than 4 characters. Example: <code>bngz</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idodontologo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="idodontologo"                data-endpoint="POSTapi-citas"
               value="miyv"
               data-component="body">
    <br>
<p>Must not be greater than 4 characters. Example: <code>miyv</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idpaciente</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="idpaciente"                data-endpoint="POSTapi-citas"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>fecha</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="fecha"                data-endpoint="POSTapi-citas"
               value="2026-07-24T19:27:56"
               data-component="body">
    <br>
<p>Must be a valid date. Example: <code>2026-07-24T19:27:56</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hora</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hora"                data-endpoint="POSTapi-citas"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>motivo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="motivo"                data-endpoint="POSTapi-citas"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 250 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>estado</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="estado"                data-endpoint="POSTapi-citas"
               value="gzmiyvdljnikhway"
               data-component="body">
    <br>
<p>Must not be greater than 20 characters. Example: <code>gzmiyvdljnikhway</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-citas--id-">GET api/citas/{id}</h2>

<p>
</p>



<span id="example-requests-GETapi-citas--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/citas/C001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/citas/C001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-citas--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;idcita&quot;: &quot;C001&quot;,
    &quot;idodontologo&quot;: &quot;O001&quot;,
    &quot;idpaciente&quot;: &quot;2001&quot;,
    &quot;fecha&quot;: &quot;2025-01-10&quot;,
    &quot;hora&quot;: &quot;09:00:00&quot;,
    &quot;motivo&quot;: &quot;Limpieza general&quot;,
    &quot;estado&quot;: &quot;atendido&quot;,
    &quot;paciente&quot;: {
        &quot;idpaciente&quot;: &quot;2001&quot;,
        &quot;nompaciente&quot;: &quot;Juan Torres&quot;,
        &quot;direccion&quot;: &quot;Tambo&quot;,
        &quot;telefono&quot;: &quot;987654321&quot;,
        &quot;dni&quot;: 12345678,
        &quot;correo&quot;: &quot;juan.torres@gmail.com&quot;
    },
    &quot;odontologo&quot;: {
        &quot;idodontologo&quot;: &quot;O001&quot;,
        &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
        &quot;especialidad&quot;: &quot;Limpieza general&quot;,
        &quot;telefono&quot;: &quot;901122334&quot;,
        &quot;tarifa&quot;: &quot;150&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-citas--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-citas--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-citas--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-citas--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-citas--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-citas--id-" data-method="GET"
      data-path="api/citas/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-citas--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-citas--id-"
                    onclick="tryItOut('GETapi-citas--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-citas--id-"
                    onclick="cancelTryOut('GETapi-citas--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-citas--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/citas/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-citas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-citas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-citas--id-"
               value="C001"
               data-component="url">
    <br>
<p>The ID of the cita. Example: <code>C001</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-citas--id-">PUT api/citas/{id}</h2>

<p>
</p>



<span id="example-requests-PUTapi-citas--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/citas/C001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"idodontologo\": \"bngz\",
    \"idpaciente\": 4326.41688,
    \"fecha\": \"2026-07-24T19:27:56\",
    \"motivo\": \"m\",
    \"estado\": \"iyvdljnikhwaykcm\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/citas/C001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "idodontologo": "bngz",
    "idpaciente": 4326.41688,
    "fecha": "2026-07-24T19:27:56",
    "motivo": "m",
    "estado": "iyvdljnikhwaykcm"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-citas--id-">
</span>
<span id="execution-results-PUTapi-citas--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-citas--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-citas--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-citas--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-citas--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-citas--id-" data-method="PUT"
      data-path="api/citas/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-citas--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-citas--id-"
                    onclick="tryItOut('PUTapi-citas--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-citas--id-"
                    onclick="cancelTryOut('PUTapi-citas--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-citas--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/citas/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/citas/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-citas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-citas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-citas--id-"
               value="C001"
               data-component="url">
    <br>
<p>The ID of the cita. Example: <code>C001</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idodontologo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="idodontologo"                data-endpoint="PUTapi-citas--id-"
               value="bngz"
               data-component="body">
    <br>
<p>Must not be greater than 4 characters. Example: <code>bngz</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idpaciente</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="idpaciente"                data-endpoint="PUTapi-citas--id-"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>fecha</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="fecha"                data-endpoint="PUTapi-citas--id-"
               value="2026-07-24T19:27:56"
               data-component="body">
    <br>
<p>Must be a valid date. Example: <code>2026-07-24T19:27:56</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hora</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hora"                data-endpoint="PUTapi-citas--id-"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>motivo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="motivo"                data-endpoint="PUTapi-citas--id-"
               value="m"
               data-component="body">
    <br>
<p>Must not be greater than 250 characters. Example: <code>m</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>estado</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="estado"                data-endpoint="PUTapi-citas--id-"
               value="iyvdljnikhwaykcm"
               data-component="body">
    <br>
<p>Must not be greater than 20 characters. Example: <code>iyvdljnikhwaykcm</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-citas--id-">DELETE api/citas/{id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-citas--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/citas/C001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/citas/C001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-citas--id-">
</span>
<span id="execution-results-DELETEapi-citas--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-citas--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-citas--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-citas--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-citas--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-citas--id-" data-method="DELETE"
      data-path="api/citas/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-citas--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-citas--id-"
                    onclick="tryItOut('DELETEapi-citas--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-citas--id-"
                    onclick="cancelTryOut('DELETEapi-citas--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-citas--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/citas/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-citas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-citas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-citas--id-"
               value="C001"
               data-component="url">
    <br>
<p>The ID of the cita. Example: <code>C001</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-tratamientos">GET api/tratamientos</h2>

<p>
</p>



<span id="example-requests-GETapi-tratamientos">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/tratamientos" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/tratamientos"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-tratamientos">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;idtratamiento&quot;: &quot;T001&quot;,
        &quot;idcita&quot;: &quot;C001&quot;,
        &quot;descripcion&quot;: &quot;Limpieza general&quot;,
        &quot;costo&quot;: &quot;300&quot;,
        &quot;observaciones&quot;: &quot;Ninguna observacion&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C001&quot;,
            &quot;idodontologo&quot;: &quot;O001&quot;,
            &quot;idpaciente&quot;: &quot;2001&quot;,
            &quot;fecha&quot;: &quot;2025-01-10&quot;,
            &quot;hora&quot;: &quot;09:00:00&quot;,
            &quot;motivo&quot;: &quot;Limpieza general&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2001&quot;,
                &quot;nompaciente&quot;: &quot;Juan Torres&quot;,
                &quot;direccion&quot;: &quot;Tambo&quot;,
                &quot;telefono&quot;: &quot;987654321&quot;,
                &quot;dni&quot;: 12345678,
                &quot;correo&quot;: &quot;juan.torres@gmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O001&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
                &quot;especialidad&quot;: &quot;Limpieza general&quot;,
                &quot;telefono&quot;: &quot;901122334&quot;,
                &quot;tarifa&quot;: &quot;150&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T002&quot;,
        &quot;idcita&quot;: &quot;C002&quot;,
        &quot;descripcion&quot;: &quot;Tratamiento de caries&quot;,
        &quot;costo&quot;: &quot;280&quot;,
        &quot;observaciones&quot;: &quot;Ninguna observacion&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C002&quot;,
            &quot;idodontologo&quot;: &quot;O002&quot;,
            &quot;idpaciente&quot;: &quot;2002&quot;,
            &quot;fecha&quot;: &quot;2025-01-01&quot;,
            &quot;hora&quot;: &quot;10:00:00&quot;,
            &quot;motivo&quot;: &quot;Tratamiento de caries&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2002&quot;,
                &quot;nompaciente&quot;: &quot;Maria Quispe&quot;,
                &quot;direccion&quot;: &quot;Chilca&quot;,
                &quot;telefono&quot;: &quot;988112233&quot;,
                &quot;dni&quot;: 23456789,
                &quot;correo&quot;: &quot;maria.quispe@yahoo.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O002&quot;,
                &quot;nomodontologo&quot;: &quot;Dr. Miguel Torres&quot;,
                &quot;especialidad&quot;: &quot;Tratamiento de caries&quot;,
                &quot;telefono&quot;: &quot;902233445&quot;,
                &quot;tarifa&quot;: &quot;180&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T003&quot;,
        &quot;idcita&quot;: &quot;C003&quot;,
        &quot;descripcion&quot;: &quot;Colocacion de implante&quot;,
        &quot;costo&quot;: &quot;350&quot;,
        &quot;observaciones&quot;: &quot;Caso exitoso&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C003&quot;,
            &quot;idodontologo&quot;: &quot;O003&quot;,
            &quot;idpaciente&quot;: &quot;2003&quot;,
            &quot;fecha&quot;: &quot;2025-01-21&quot;,
            &quot;hora&quot;: &quot;11:00:00&quot;,
            &quot;motivo&quot;: &quot;Colocacion de implante&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2003&quot;,
                &quot;nompaciente&quot;: &quot;Carlos Soto&quot;,
                &quot;direccion&quot;: &quot;Tambo&quot;,
                &quot;telefono&quot;: &quot;989223344&quot;,
                &quot;dni&quot;: 34567890,
                &quot;correo&quot;: &quot;carlos.soto@outlook.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O003&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Cecilia Ruiz&quot;,
                &quot;especialidad&quot;: &quot;Colocacion de implante&quot;,
                &quot;telefono&quot;: &quot;903344556&quot;,
                &quot;tarifa&quot;: &quot;170&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T004&quot;,
        &quot;idcita&quot;: &quot;C004&quot;,
        &quot;descripcion&quot;: &quot;Blanqueamiento dental&quot;,
        &quot;costo&quot;: &quot;270&quot;,
        &quot;observaciones&quot;: &quot;Resultado esperado&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C004&quot;,
            &quot;idodontologo&quot;: &quot;O004&quot;,
            &quot;idpaciente&quot;: &quot;2004&quot;,
            &quot;fecha&quot;: &quot;2025-01-23&quot;,
            &quot;hora&quot;: &quot;12:00:00&quot;,
            &quot;motivo&quot;: &quot;Blanqueamiento dental&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2004&quot;,
                &quot;nompaciente&quot;: &quot;Lucia Ramos&quot;,
                &quot;direccion&quot;: &quot;Chupaca&quot;,
                &quot;telefono&quot;: &quot;987778899&quot;,
                &quot;dni&quot;: 45678901,
                &quot;correo&quot;: &quot;lucia.ramos@gmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O004&quot;,
                &quot;nomodontologo&quot;: &quot;Dr. Jorge Limon&quot;,
                &quot;especialidad&quot;: &quot;Blanqueamiento dental&quot;,
                &quot;telefono&quot;: &quot;904455667&quot;,
                &quot;tarifa&quot;: &quot;220&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T005&quot;,
        &quot;idcita&quot;: &quot;C005&quot;,
        &quot;descripcion&quot;: &quot;Tratamiento de encias&quot;,
        &quot;costo&quot;: &quot;320&quot;,
        &quot;observaciones&quot;: &quot;Buena evolucion&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C005&quot;,
            &quot;idodontologo&quot;: &quot;O005&quot;,
            &quot;idpaciente&quot;: &quot;2005&quot;,
            &quot;fecha&quot;: &quot;2025-02-14&quot;,
            &quot;hora&quot;: &quot;13:00:00&quot;,
            &quot;motivo&quot;: &quot;Tratamiento de encias&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2005&quot;,
                &quot;nompaciente&quot;: &quot;Pedro Mendoza&quot;,
                &quot;direccion&quot;: &quot;Chilca&quot;,
                &quot;telefono&quot;: &quot;981112233&quot;,
                &quot;dni&quot;: 56789012,
                &quot;correo&quot;: &quot;pedro.mendoza@hotmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O005&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Laura Castillo&quot;,
                &quot;especialidad&quot;: &quot;Tratamiento de encias&quot;,
                &quot;telefono&quot;: &quot;905566778&quot;,
                &quot;tarifa&quot;: &quot;200&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T006&quot;,
        &quot;idcita&quot;: &quot;C006&quot;,
        &quot;descripcion&quot;: &quot;Extraccion de muela&quot;,
        &quot;costo&quot;: &quot;400&quot;,
        &quot;observaciones&quot;: &quot;Sin complicaciones&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C006&quot;,
            &quot;idodontologo&quot;: &quot;O006&quot;,
            &quot;idpaciente&quot;: &quot;2006&quot;,
            &quot;fecha&quot;: &quot;2025-02-15&quot;,
            &quot;hora&quot;: &quot;14:00:00&quot;,
            &quot;motivo&quot;: &quot;Extraccion de muela&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2006&quot;,
                &quot;nompaciente&quot;: &quot;Ana Paredes&quot;,
                &quot;direccion&quot;: &quot;Tambo&quot;,
                &quot;telefono&quot;: &quot;982334455&quot;,
                &quot;dni&quot;: 67890123,
                &quot;correo&quot;: &quot;ana.paredes@live.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O006&quot;,
                &quot;nomodontologo&quot;: &quot;Dr. Andres Gamarra&quot;,
                &quot;especialidad&quot;: &quot;Extraccion de muela&quot;,
                &quot;telefono&quot;: &quot;906677889&quot;,
                &quot;tarifa&quot;: &quot;250&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T007&quot;,
        &quot;idcita&quot;: &quot;C007&quot;,
        &quot;descripcion&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
        &quot;costo&quot;: &quot;310&quot;,
        &quot;observaciones&quot;: &quot;Control en 6 meses&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C007&quot;,
            &quot;idodontologo&quot;: &quot;O007&quot;,
            &quot;idpaciente&quot;: &quot;2007&quot;,
            &quot;fecha&quot;: &quot;2025-03-06&quot;,
            &quot;hora&quot;: &quot;15:00:00&quot;,
            &quot;motivo&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
            &quot;estado&quot;: &quot;pendiente&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2007&quot;,
                &quot;nompaciente&quot;: &quot;Jose Vargas&quot;,
                &quot;direccion&quot;: &quot;Chilca&quot;,
                &quot;telefono&quot;: &quot;983445566&quot;,
                &quot;dni&quot;: 78901234,
                &quot;correo&quot;: &quot;jose.vargas@gmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O007&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Teresa Salas&quot;,
                &quot;especialidad&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
                &quot;telefono&quot;: &quot;907788990&quot;,
                &quot;tarifa&quot;: &quot;160&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T008&quot;,
        &quot;idcita&quot;: &quot;C008&quot;,
        &quot;descripcion&quot;: &quot;Protesis parcial&quot;,
        &quot;costo&quot;: &quot;290&quot;,
        &quot;observaciones&quot;: &quot;Buen ajuste&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C008&quot;,
            &quot;idodontologo&quot;: &quot;O008&quot;,
            &quot;idpaciente&quot;: &quot;2008&quot;,
            &quot;fecha&quot;: &quot;2025-03-17&quot;,
            &quot;hora&quot;: &quot;16:00:00&quot;,
            &quot;motivo&quot;: &quot;Protesis parcial&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2008&quot;,
                &quot;nompaciente&quot;: &quot;Luisa Leon&quot;,
                &quot;direccion&quot;: &quot;Chupaca&quot;,
                &quot;telefono&quot;: &quot;984556677&quot;,
                &quot;dni&quot;: 89012345,
                &quot;correo&quot;: &quot;luisa.leon@yahoo.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O008&quot;,
                &quot;nomodontologo&quot;: &quot;Dr. Luis Villanueva&quot;,
                &quot;especialidad&quot;: &quot;Protesis parcial&quot;,
                &quot;telefono&quot;: &quot;908899001&quot;,
                &quot;tarifa&quot;: &quot;210&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T009&quot;,
        &quot;idcita&quot;: &quot;C009&quot;,
        &quot;descripcion&quot;: &quot;Rehabilitacion total&quot;,
        &quot;costo&quot;: &quot;330&quot;,
        &quot;observaciones&quot;: &quot;Tratamiento largo&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C009&quot;,
            &quot;idodontologo&quot;: &quot;O009&quot;,
            &quot;idpaciente&quot;: &quot;2009&quot;,
            &quot;fecha&quot;: &quot;2025-03-28&quot;,
            &quot;hora&quot;: &quot;17:00:00&quot;,
            &quot;motivo&quot;: &quot;Rehabilitacion total&quot;,
            &quot;estado&quot;: &quot;pendiente&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2009&quot;,
                &quot;nompaciente&quot;: &quot;Diego Huaman&quot;,
                &quot;direccion&quot;: &quot;Tambo&quot;,
                &quot;telefono&quot;: &quot;985667788&quot;,
                &quot;dni&quot;: 90123456,
                &quot;correo&quot;: &quot;diego.huaman@hotmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O009&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Patricia Loayza&quot;,
                &quot;especialidad&quot;: &quot;Rehabilitacion total&quot;,
                &quot;telefono&quot;: &quot;909900112&quot;,
                &quot;tarifa&quot;: &quot;190&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T010&quot;,
        &quot;idcita&quot;: &quot;C010&quot;,
        &quot;descripcion&quot;: &quot;Limpieza general&quot;,
        &quot;costo&quot;: &quot;300&quot;,
        &quot;observaciones&quot;: &quot;Informe entregado&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C010&quot;,
            &quot;idodontologo&quot;: &quot;O001&quot;,
            &quot;idpaciente&quot;: &quot;2010&quot;,
            &quot;fecha&quot;: &quot;2025-04-10&quot;,
            &quot;hora&quot;: &quot;18:00:00&quot;,
            &quot;motivo&quot;: &quot;Limpieza general&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2010&quot;,
                &quot;nompaciente&quot;: &quot;Rosa Churata&quot;,
                &quot;direccion&quot;: &quot;Chilca&quot;,
                &quot;telefono&quot;: &quot;986778899&quot;,
                &quot;dni&quot;: 91234567,
                &quot;correo&quot;: &quot;rosa.churata@gmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O001&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
                &quot;especialidad&quot;: &quot;Limpieza general&quot;,
                &quot;telefono&quot;: &quot;901122334&quot;,
                &quot;tarifa&quot;: &quot;150&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T011&quot;,
        &quot;idcita&quot;: &quot;C011&quot;,
        &quot;descripcion&quot;: &quot;Limpieza general&quot;,
        &quot;costo&quot;: &quot;300&quot;,
        &quot;observaciones&quot;: &quot;Requiere seguimiento&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C011&quot;,
            &quot;idodontologo&quot;: &quot;O001&quot;,
            &quot;idpaciente&quot;: &quot;2011&quot;,
            &quot;fecha&quot;: &quot;2025-04-15&quot;,
            &quot;hora&quot;: &quot;08:00:00&quot;,
            &quot;motivo&quot;: &quot;Limpieza general&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2011&quot;,
                &quot;nompaciente&quot;: &quot;Valeria Salazar&quot;,
                &quot;direccion&quot;: &quot;Tambo&quot;,
                &quot;telefono&quot;: &quot;987123456&quot;,
                &quot;dni&quot;: 92345678,
                &quot;correo&quot;: &quot;valeria.salazar@gmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O001&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
                &quot;especialidad&quot;: &quot;Limpieza general&quot;,
                &quot;telefono&quot;: &quot;901122334&quot;,
                &quot;tarifa&quot;: &quot;150&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T012&quot;,
        &quot;idcita&quot;: &quot;C012&quot;,
        &quot;descripcion&quot;: &quot;Tratamiento de caries&quot;,
        &quot;costo&quot;: &quot;280&quot;,
        &quot;observaciones&quot;: &quot;Caries profundas tratadas&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C012&quot;,
            &quot;idodontologo&quot;: &quot;O002&quot;,
            &quot;idpaciente&quot;: &quot;2012&quot;,
            &quot;fecha&quot;: &quot;2025-04-16&quot;,
            &quot;hora&quot;: &quot;09:00:00&quot;,
            &quot;motivo&quot;: &quot;Tratamiento de caries&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2012&quot;,
                &quot;nompaciente&quot;: &quot;Andres Huerta&quot;,
                &quot;direccion&quot;: &quot;Chilca&quot;,
                &quot;telefono&quot;: &quot;988234567&quot;,
                &quot;dni&quot;: 93456789,
                &quot;correo&quot;: &quot;andres.huerta@yahoo.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O002&quot;,
                &quot;nomodontologo&quot;: &quot;Dr. Miguel Torres&quot;,
                &quot;especialidad&quot;: &quot;Tratamiento de caries&quot;,
                &quot;telefono&quot;: &quot;902233445&quot;,
                &quot;tarifa&quot;: &quot;180&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T013&quot;,
        &quot;idcita&quot;: &quot;C013&quot;,
        &quot;descripcion&quot;: &quot;Colocacion de implante&quot;,
        &quot;costo&quot;: &quot;350&quot;,
        &quot;observaciones&quot;: &quot;Buen proceso de cicatrizaci&oacute;n&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C013&quot;,
            &quot;idodontologo&quot;: &quot;O003&quot;,
            &quot;idpaciente&quot;: &quot;2013&quot;,
            &quot;fecha&quot;: &quot;2025-04-17&quot;,
            &quot;hora&quot;: &quot;10:00:00&quot;,
            &quot;motivo&quot;: &quot;Colocacion de implante&quot;,
            &quot;estado&quot;: &quot;pendiente&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2013&quot;,
                &quot;nompaciente&quot;: &quot;Camila Meza&quot;,
                &quot;direccion&quot;: &quot;Chupaca&quot;,
                &quot;telefono&quot;: &quot;989345678&quot;,
                &quot;dni&quot;: 94567890,
                &quot;correo&quot;: &quot;camila.meza@outlook.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O003&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Cecilia Ruiz&quot;,
                &quot;especialidad&quot;: &quot;Colocacion de implante&quot;,
                &quot;telefono&quot;: &quot;903344556&quot;,
                &quot;tarifa&quot;: &quot;170&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T014&quot;,
        &quot;idcita&quot;: &quot;C014&quot;,
        &quot;descripcion&quot;: &quot;Blanqueamiento dental&quot;,
        &quot;costo&quot;: &quot;270&quot;,
        &quot;observaciones&quot;: &quot;Color uniforme alcanzado&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C014&quot;,
            &quot;idodontologo&quot;: &quot;O004&quot;,
            &quot;idpaciente&quot;: &quot;2014&quot;,
            &quot;fecha&quot;: &quot;2025-04-18&quot;,
            &quot;hora&quot;: &quot;11:00:00&quot;,
            &quot;motivo&quot;: &quot;Blanqueamiento dental&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2014&quot;,
                &quot;nompaciente&quot;: &quot;Sebastian Poma&quot;,
                &quot;direccion&quot;: &quot;Tambo&quot;,
                &quot;telefono&quot;: &quot;987456789&quot;,
                &quot;dni&quot;: 95678901,
                &quot;correo&quot;: &quot;sebastian.poma@gmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O004&quot;,
                &quot;nomodontologo&quot;: &quot;Dr. Jorge Limon&quot;,
                &quot;especialidad&quot;: &quot;Blanqueamiento dental&quot;,
                &quot;telefono&quot;: &quot;904455667&quot;,
                &quot;tarifa&quot;: &quot;220&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T015&quot;,
        &quot;idcita&quot;: &quot;C015&quot;,
        &quot;descripcion&quot;: &quot;Tratamiento de encias&quot;,
        &quot;costo&quot;: &quot;320&quot;,
        &quot;observaciones&quot;: &quot;Enc&iacute;as desinflamadas&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C015&quot;,
            &quot;idodontologo&quot;: &quot;O005&quot;,
            &quot;idpaciente&quot;: &quot;2015&quot;,
            &quot;fecha&quot;: &quot;2025-04-19&quot;,
            &quot;hora&quot;: &quot;12:00:00&quot;,
            &quot;motivo&quot;: &quot;Tratamiento de encias&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2015&quot;,
                &quot;nompaciente&quot;: &quot;Daniela Cruz&quot;,
                &quot;direccion&quot;: &quot;Chilca&quot;,
                &quot;telefono&quot;: &quot;988567890&quot;,
                &quot;dni&quot;: 96789012,
                &quot;correo&quot;: &quot;daniela.cruz@hotmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O005&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Laura Castillo&quot;,
                &quot;especialidad&quot;: &quot;Tratamiento de encias&quot;,
                &quot;telefono&quot;: &quot;905566778&quot;,
                &quot;tarifa&quot;: &quot;200&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T016&quot;,
        &quot;idcita&quot;: &quot;C016&quot;,
        &quot;descripcion&quot;: &quot;Extraccion de muela&quot;,
        &quot;costo&quot;: &quot;400&quot;,
        &quot;observaciones&quot;: &quot;Extracci&oacute;n sin dolor&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C016&quot;,
            &quot;idodontologo&quot;: &quot;O006&quot;,
            &quot;idpaciente&quot;: &quot;2016&quot;,
            &quot;fecha&quot;: &quot;2025-04-20&quot;,
            &quot;hora&quot;: &quot;13:00:00&quot;,
            &quot;motivo&quot;: &quot;Extraccion de muela&quot;,
            &quot;estado&quot;: &quot;pendiente&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2016&quot;,
                &quot;nompaciente&quot;: &quot;Matias Rojas&quot;,
                &quot;direccion&quot;: &quot;Chupaca&quot;,
                &quot;telefono&quot;: &quot;989678901&quot;,
                &quot;dni&quot;: 97890123,
                &quot;correo&quot;: &quot;matias.rojas@live.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O006&quot;,
                &quot;nomodontologo&quot;: &quot;Dr. Andres Gamarra&quot;,
                &quot;especialidad&quot;: &quot;Extraccion de muela&quot;,
                &quot;telefono&quot;: &quot;906677889&quot;,
                &quot;tarifa&quot;: &quot;250&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T017&quot;,
        &quot;idcita&quot;: &quot;C017&quot;,
        &quot;descripcion&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
        &quot;costo&quot;: &quot;310&quot;,
        &quot;observaciones&quot;: &quot;Dientes protegidos&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C017&quot;,
            &quot;idodontologo&quot;: &quot;O007&quot;,
            &quot;idpaciente&quot;: &quot;2017&quot;,
            &quot;fecha&quot;: &quot;2025-04-21&quot;,
            &quot;hora&quot;: &quot;14:00:00&quot;,
            &quot;motivo&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2017&quot;,
                &quot;nompaciente&quot;: &quot;Jimena Aguilar&quot;,
                &quot;direccion&quot;: &quot;Tambo&quot;,
                &quot;telefono&quot;: &quot;987789012&quot;,
                &quot;dni&quot;: 98901234,
                &quot;correo&quot;: &quot;jimena.aguilar@gmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O007&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Teresa Salas&quot;,
                &quot;especialidad&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
                &quot;telefono&quot;: &quot;907788990&quot;,
                &quot;tarifa&quot;: &quot;160&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T018&quot;,
        &quot;idcita&quot;: &quot;C018&quot;,
        &quot;descripcion&quot;: &quot;Protesis parcial&quot;,
        &quot;costo&quot;: &quot;290&quot;,
        &quot;observaciones&quot;: &quot;Buena adaptaci&oacute;n&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C018&quot;,
            &quot;idodontologo&quot;: &quot;O008&quot;,
            &quot;idpaciente&quot;: &quot;2018&quot;,
            &quot;fecha&quot;: &quot;2025-04-22&quot;,
            &quot;hora&quot;: &quot;15:00:00&quot;,
            &quot;motivo&quot;: &quot;Protesis parcial&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2018&quot;,
                &quot;nompaciente&quot;: &quot;Alejandro Paredes&quot;,
                &quot;direccion&quot;: &quot;Chilca&quot;,
                &quot;telefono&quot;: &quot;988890123&quot;,
                &quot;dni&quot;: 99012345,
                &quot;correo&quot;: &quot;alejandro.paredes@yahoo.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O008&quot;,
                &quot;nomodontologo&quot;: &quot;Dr. Luis Villanueva&quot;,
                &quot;especialidad&quot;: &quot;Protesis parcial&quot;,
                &quot;telefono&quot;: &quot;908899001&quot;,
                &quot;tarifa&quot;: &quot;210&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T019&quot;,
        &quot;idcita&quot;: &quot;C019&quot;,
        &quot;descripcion&quot;: &quot;Rehabilitacion total&quot;,
        &quot;costo&quot;: &quot;330&quot;,
        &quot;observaciones&quot;: &quot;En progreso&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C019&quot;,
            &quot;idodontologo&quot;: &quot;O009&quot;,
            &quot;idpaciente&quot;: &quot;2019&quot;,
            &quot;fecha&quot;: &quot;2025-04-23&quot;,
            &quot;hora&quot;: &quot;16:00:00&quot;,
            &quot;motivo&quot;: &quot;Rehabilitacion total&quot;,
            &quot;estado&quot;: &quot;pendiente&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2019&quot;,
                &quot;nompaciente&quot;: &quot;Lucero Mendoza&quot;,
                &quot;direccion&quot;: &quot;Chupaca&quot;,
                &quot;telefono&quot;: &quot;989901234&quot;,
                &quot;dni&quot;: 90123456,
                &quot;correo&quot;: &quot;lucero.mendoza@outlook.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O009&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Patricia Loayza&quot;,
                &quot;especialidad&quot;: &quot;Rehabilitacion total&quot;,
                &quot;telefono&quot;: &quot;909900112&quot;,
                &quot;tarifa&quot;: &quot;190&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T020&quot;,
        &quot;idcita&quot;: &quot;C020&quot;,
        &quot;descripcion&quot;: &quot;Rehabilitacion total&quot;,
        &quot;costo&quot;: &quot;330&quot;,
        &quot;observaciones&quot;: &quot;Sin sarro residual&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C020&quot;,
            &quot;idodontologo&quot;: &quot;O009&quot;,
            &quot;idpaciente&quot;: &quot;2020&quot;,
            &quot;fecha&quot;: &quot;2025-04-24&quot;,
            &quot;hora&quot;: &quot;17:00:00&quot;,
            &quot;motivo&quot;: &quot;Rehabilitacion total&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2020&quot;,
                &quot;nompaciente&quot;: &quot;Renzo Gutierrez&quot;,
                &quot;direccion&quot;: &quot;Tambo&quot;,
                &quot;telefono&quot;: &quot;987012345&quot;,
                &quot;dni&quot;: 91234567,
                &quot;correo&quot;: &quot;renzo.gutierrez@gmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O009&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Patricia Loayza&quot;,
                &quot;especialidad&quot;: &quot;Rehabilitacion total&quot;,
                &quot;telefono&quot;: &quot;909900112&quot;,
                &quot;tarifa&quot;: &quot;190&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T021&quot;,
        &quot;idcita&quot;: &quot;C021&quot;,
        &quot;descripcion&quot;: &quot;Limpieza general&quot;,
        &quot;costo&quot;: &quot;300&quot;,
        &quot;observaciones&quot;: &quot;Recuperaci&oacute;n favorable&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C021&quot;,
            &quot;idodontologo&quot;: &quot;O001&quot;,
            &quot;idpaciente&quot;: &quot;2021&quot;,
            &quot;fecha&quot;: &quot;2025-04-25&quot;,
            &quot;hora&quot;: &quot;08:30:00&quot;,
            &quot;motivo&quot;: &quot;Limpieza general&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2021&quot;,
                &quot;nompaciente&quot;: &quot;Fiorella Ramos&quot;,
                &quot;direccion&quot;: &quot;Chilca&quot;,
                &quot;telefono&quot;: &quot;988123456&quot;,
                &quot;dni&quot;: 92345678,
                &quot;correo&quot;: &quot;fiorella.ramos@hotmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O001&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
                &quot;especialidad&quot;: &quot;Limpieza general&quot;,
                &quot;telefono&quot;: &quot;901122334&quot;,
                &quot;tarifa&quot;: &quot;150&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T022&quot;,
        &quot;idcita&quot;: &quot;C022&quot;,
        &quot;descripcion&quot;: &quot;Tratamiento de caries&quot;,
        &quot;costo&quot;: &quot;280&quot;,
        &quot;observaciones&quot;: &quot;Post-operatorio estable&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C022&quot;,
            &quot;idodontologo&quot;: &quot;O002&quot;,
            &quot;idpaciente&quot;: &quot;2022&quot;,
            &quot;fecha&quot;: &quot;2025-04-26&quot;,
            &quot;hora&quot;: &quot;09:30:00&quot;,
            &quot;motivo&quot;: &quot;Tratamiento de caries&quot;,
            &quot;estado&quot;: &quot;pendiente&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2022&quot;,
                &quot;nompaciente&quot;: &quot;Santiago Quispe&quot;,
                &quot;direccion&quot;: &quot;Chupaca&quot;,
                &quot;telefono&quot;: &quot;989234567&quot;,
                &quot;dni&quot;: 93456789,
                &quot;correo&quot;: &quot;santiago.quispe@live.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O002&quot;,
                &quot;nomodontologo&quot;: &quot;Dr. Miguel Torres&quot;,
                &quot;especialidad&quot;: &quot;Tratamiento de caries&quot;,
                &quot;telefono&quot;: &quot;902233445&quot;,
                &quot;tarifa&quot;: &quot;180&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T023&quot;,
        &quot;idcita&quot;: &quot;C023&quot;,
        &quot;descripcion&quot;: &quot;Colocacion de implante&quot;,
        &quot;costo&quot;: &quot;350&quot;,
        &quot;observaciones&quot;: &quot;Satisfacci&oacute;n del paciente&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C023&quot;,
            &quot;idodontologo&quot;: &quot;O003&quot;,
            &quot;idpaciente&quot;: &quot;2023&quot;,
            &quot;fecha&quot;: &quot;2025-04-27&quot;,
            &quot;hora&quot;: &quot;10:30:00&quot;,
            &quot;motivo&quot;: &quot;Colocacion de implante&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2023&quot;,
                &quot;nompaciente&quot;: &quot;Melany Torres&quot;,
                &quot;direccion&quot;: &quot;Tambo&quot;,
                &quot;telefono&quot;: &quot;987345678&quot;,
                &quot;dni&quot;: 94567890,
                &quot;correo&quot;: &quot;melany.torres@gmail.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O003&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Cecilia Ruiz&quot;,
                &quot;especialidad&quot;: &quot;Colocacion de implante&quot;,
                &quot;telefono&quot;: &quot;903344556&quot;,
                &quot;tarifa&quot;: &quot;170&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T024&quot;,
        &quot;idcita&quot;: &quot;C024&quot;,
        &quot;descripcion&quot;: &quot;Blanqueamiento dental&quot;,
        &quot;costo&quot;: &quot;270&quot;,
        &quot;observaciones&quot;: &quot;Tratamiento preventivo&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C024&quot;,
            &quot;idodontologo&quot;: &quot;O004&quot;,
            &quot;idpaciente&quot;: &quot;2024&quot;,
            &quot;fecha&quot;: &quot;2025-04-28&quot;,
            &quot;hora&quot;: &quot;11:30:00&quot;,
            &quot;motivo&quot;: &quot;Blanqueamiento dental&quot;,
            &quot;estado&quot;: &quot;pendiente&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2024&quot;,
                &quot;nompaciente&quot;: &quot;Gonzalo Huam&aacute;n&quot;,
                &quot;direccion&quot;: &quot;Chilca&quot;,
                &quot;telefono&quot;: &quot;988456789&quot;,
                &quot;dni&quot;: 95678901,
                &quot;correo&quot;: &quot;gonzalo.huaman@yahoo.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O004&quot;,
                &quot;nomodontologo&quot;: &quot;Dr. Jorge Limon&quot;,
                &quot;especialidad&quot;: &quot;Blanqueamiento dental&quot;,
                &quot;telefono&quot;: &quot;904455667&quot;,
                &quot;tarifa&quot;: &quot;220&quot;
            }
        }
    },
    {
        &quot;idtratamiento&quot;: &quot;T025&quot;,
        &quot;idcita&quot;: &quot;C025&quot;,
        &quot;descripcion&quot;: &quot;Tratamiento de encias&quot;,
        &quot;costo&quot;: &quot;320&quot;,
        &quot;observaciones&quot;: &quot;Extracci&oacute;n de muela del juicio&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C025&quot;,
            &quot;idodontologo&quot;: &quot;O005&quot;,
            &quot;idpaciente&quot;: &quot;2025&quot;,
            &quot;fecha&quot;: &quot;2025-04-29&quot;,
            &quot;hora&quot;: &quot;12:30:00&quot;,
            &quot;motivo&quot;: &quot;Tratamiento de encias&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2025&quot;,
                &quot;nompaciente&quot;: &quot;Karla Villanueva&quot;,
                &quot;direccion&quot;: &quot;Chupaca&quot;,
                &quot;telefono&quot;: &quot;989567890&quot;,
                &quot;dni&quot;: 96789012,
                &quot;correo&quot;: &quot;karla.villanueva@outlook.com&quot;
            },
            &quot;odontologo&quot;: {
                &quot;idodontologo&quot;: &quot;O005&quot;,
                &quot;nomodontologo&quot;: &quot;Dra. Laura Castillo&quot;,
                &quot;especialidad&quot;: &quot;Tratamiento de encias&quot;,
                &quot;telefono&quot;: &quot;905566778&quot;,
                &quot;tarifa&quot;: &quot;200&quot;
            }
        }
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-tratamientos" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-tratamientos"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-tratamientos"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-tratamientos" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-tratamientos">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-tratamientos" data-method="GET"
      data-path="api/tratamientos"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-tratamientos', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-tratamientos"
                    onclick="tryItOut('GETapi-tratamientos');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-tratamientos"
                    onclick="cancelTryOut('GETapi-tratamientos');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-tratamientos"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/tratamientos</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-tratamientos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-tratamientos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-tratamientos">POST api/tratamientos</h2>

<p>
</p>



<span id="example-requests-POSTapi-tratamientos">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/tratamientos" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"idtratamiento\": \"bngz\",
    \"idcita\": \"miyv\",
    \"descripcion\": \"d\",
    \"costo\": 4326.41688,
    \"observaciones\": \"m\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/tratamientos"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "idtratamiento": "bngz",
    "idcita": "miyv",
    "descripcion": "d",
    "costo": 4326.41688,
    "observaciones": "m"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-tratamientos">
</span>
<span id="execution-results-POSTapi-tratamientos" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-tratamientos"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-tratamientos"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-tratamientos" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-tratamientos">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-tratamientos" data-method="POST"
      data-path="api/tratamientos"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-tratamientos', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-tratamientos"
                    onclick="tryItOut('POSTapi-tratamientos');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-tratamientos"
                    onclick="cancelTryOut('POSTapi-tratamientos');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-tratamientos"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/tratamientos</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-tratamientos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-tratamientos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idtratamiento</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="idtratamiento"                data-endpoint="POSTapi-tratamientos"
               value="bngz"
               data-component="body">
    <br>
<p>Must not be greater than 4 characters. Example: <code>bngz</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idcita</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="idcita"                data-endpoint="POSTapi-tratamientos"
               value="miyv"
               data-component="body">
    <br>
<p>Must not be greater than 4 characters. Example: <code>miyv</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>descripcion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="descripcion"                data-endpoint="POSTapi-tratamientos"
               value="d"
               data-component="body">
    <br>
<p>Must not be greater than 250 characters. Example: <code>d</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>costo</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="costo"                data-endpoint="POSTapi-tratamientos"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>observaciones</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="observaciones"                data-endpoint="POSTapi-tratamientos"
               value="m"
               data-component="body">
    <br>
<p>Must not be greater than 150 characters. Example: <code>m</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-tratamientos--id-">GET api/tratamientos/{id}</h2>

<p>
</p>



<span id="example-requests-GETapi-tratamientos--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/tratamientos/T001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/tratamientos/T001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-tratamientos--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;idtratamiento&quot;: &quot;T001&quot;,
    &quot;idcita&quot;: &quot;C001&quot;,
    &quot;descripcion&quot;: &quot;Limpieza general&quot;,
    &quot;costo&quot;: &quot;300&quot;,
    &quot;observaciones&quot;: &quot;Ninguna observacion&quot;,
    &quot;cita&quot;: {
        &quot;idcita&quot;: &quot;C001&quot;,
        &quot;idodontologo&quot;: &quot;O001&quot;,
        &quot;idpaciente&quot;: &quot;2001&quot;,
        &quot;fecha&quot;: &quot;2025-01-10&quot;,
        &quot;hora&quot;: &quot;09:00:00&quot;,
        &quot;motivo&quot;: &quot;Limpieza general&quot;,
        &quot;estado&quot;: &quot;atendido&quot;,
        &quot;paciente&quot;: {
            &quot;idpaciente&quot;: &quot;2001&quot;,
            &quot;nompaciente&quot;: &quot;Juan Torres&quot;,
            &quot;direccion&quot;: &quot;Tambo&quot;,
            &quot;telefono&quot;: &quot;987654321&quot;,
            &quot;dni&quot;: 12345678,
            &quot;correo&quot;: &quot;juan.torres@gmail.com&quot;
        },
        &quot;odontologo&quot;: {
            &quot;idodontologo&quot;: &quot;O001&quot;,
            &quot;nomodontologo&quot;: &quot;Dra. Elena Perez&quot;,
            &quot;especialidad&quot;: &quot;Limpieza general&quot;,
            &quot;telefono&quot;: &quot;901122334&quot;,
            &quot;tarifa&quot;: &quot;150&quot;
        }
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-tratamientos--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-tratamientos--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-tratamientos--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-tratamientos--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-tratamientos--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-tratamientos--id-" data-method="GET"
      data-path="api/tratamientos/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-tratamientos--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-tratamientos--id-"
                    onclick="tryItOut('GETapi-tratamientos--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-tratamientos--id-"
                    onclick="cancelTryOut('GETapi-tratamientos--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-tratamientos--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/tratamientos/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-tratamientos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-tratamientos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-tratamientos--id-"
               value="T001"
               data-component="url">
    <br>
<p>The ID of the tratamiento. Example: <code>T001</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-tratamientos--id-">PUT api/tratamientos/{id}</h2>

<p>
</p>



<span id="example-requests-PUTapi-tratamientos--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/tratamientos/T001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"idcita\": \"bngz\",
    \"descripcion\": \"m\",
    \"costo\": 4326.41688,
    \"observaciones\": \"m\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/tratamientos/T001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "idcita": "bngz",
    "descripcion": "m",
    "costo": 4326.41688,
    "observaciones": "m"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-tratamientos--id-">
</span>
<span id="execution-results-PUTapi-tratamientos--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-tratamientos--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-tratamientos--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-tratamientos--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-tratamientos--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-tratamientos--id-" data-method="PUT"
      data-path="api/tratamientos/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-tratamientos--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-tratamientos--id-"
                    onclick="tryItOut('PUTapi-tratamientos--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-tratamientos--id-"
                    onclick="cancelTryOut('PUTapi-tratamientos--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-tratamientos--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/tratamientos/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/tratamientos/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-tratamientos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-tratamientos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-tratamientos--id-"
               value="T001"
               data-component="url">
    <br>
<p>The ID of the tratamiento. Example: <code>T001</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idcita</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="idcita"                data-endpoint="PUTapi-tratamientos--id-"
               value="bngz"
               data-component="body">
    <br>
<p>Must not be greater than 4 characters. Example: <code>bngz</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>descripcion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="descripcion"                data-endpoint="PUTapi-tratamientos--id-"
               value="m"
               data-component="body">
    <br>
<p>Must not be greater than 250 characters. Example: <code>m</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>costo</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="costo"                data-endpoint="PUTapi-tratamientos--id-"
               value="4326.41688"
               data-component="body">
    <br>
<p>Example: <code>4326.41688</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>observaciones</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="observaciones"                data-endpoint="PUTapi-tratamientos--id-"
               value="m"
               data-component="body">
    <br>
<p>Must not be greater than 150 characters. Example: <code>m</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-tratamientos--id-">DELETE api/tratamientos/{id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-tratamientos--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/tratamientos/T001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/tratamientos/T001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-tratamientos--id-">
</span>
<span id="execution-results-DELETEapi-tratamientos--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-tratamientos--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-tratamientos--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-tratamientos--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-tratamientos--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-tratamientos--id-" data-method="DELETE"
      data-path="api/tratamientos/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-tratamientos--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-tratamientos--id-"
                    onclick="tryItOut('DELETEapi-tratamientos--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-tratamientos--id-"
                    onclick="cancelTryOut('DELETEapi-tratamientos--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-tratamientos--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/tratamientos/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-tratamientos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-tratamientos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-tratamientos--id-"
               value="T001"
               data-component="url">
    <br>
<p>The ID of the tratamiento. Example: <code>T001</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-pagos">GET api/pagos</h2>

<p>
</p>



<span id="example-requests-GETapi-pagos">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/pagos" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/pagos"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-pagos">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;idpago&quot;: &quot;P001&quot;,
        &quot;idtratamiento&quot;: &quot;T001&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-10&quot;,
        &quot;importe&quot;: &quot;300&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T001&quot;,
            &quot;idcita&quot;: &quot;C001&quot;,
            &quot;descripcion&quot;: &quot;Limpieza general&quot;,
            &quot;costo&quot;: &quot;300&quot;,
            &quot;observaciones&quot;: &quot;Ninguna observacion&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C001&quot;,
                &quot;idodontologo&quot;: &quot;O001&quot;,
                &quot;idpaciente&quot;: &quot;2001&quot;,
                &quot;fecha&quot;: &quot;2025-01-10&quot;,
                &quot;hora&quot;: &quot;09:00:00&quot;,
                &quot;motivo&quot;: &quot;Limpieza general&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2001&quot;,
                    &quot;nompaciente&quot;: &quot;Juan Torres&quot;,
                    &quot;direccion&quot;: &quot;Tambo&quot;,
                    &quot;telefono&quot;: &quot;987654321&quot;,
                    &quot;dni&quot;: 12345678,
                    &quot;correo&quot;: &quot;juan.torres@gmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P002&quot;,
        &quot;idtratamiento&quot;: &quot;T002&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-11&quot;,
        &quot;importe&quot;: &quot;280&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T002&quot;,
            &quot;idcita&quot;: &quot;C002&quot;,
            &quot;descripcion&quot;: &quot;Tratamiento de caries&quot;,
            &quot;costo&quot;: &quot;280&quot;,
            &quot;observaciones&quot;: &quot;Ninguna observacion&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C002&quot;,
                &quot;idodontologo&quot;: &quot;O002&quot;,
                &quot;idpaciente&quot;: &quot;2002&quot;,
                &quot;fecha&quot;: &quot;2025-01-01&quot;,
                &quot;hora&quot;: &quot;10:00:00&quot;,
                &quot;motivo&quot;: &quot;Tratamiento de caries&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2002&quot;,
                    &quot;nompaciente&quot;: &quot;Maria Quispe&quot;,
                    &quot;direccion&quot;: &quot;Chilca&quot;,
                    &quot;telefono&quot;: &quot;988112233&quot;,
                    &quot;dni&quot;: 23456789,
                    &quot;correo&quot;: &quot;maria.quispe@yahoo.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P003&quot;,
        &quot;idtratamiento&quot;: &quot;T003&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-12&quot;,
        &quot;importe&quot;: &quot;350&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T003&quot;,
            &quot;idcita&quot;: &quot;C003&quot;,
            &quot;descripcion&quot;: &quot;Colocacion de implante&quot;,
            &quot;costo&quot;: &quot;350&quot;,
            &quot;observaciones&quot;: &quot;Caso exitoso&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C003&quot;,
                &quot;idodontologo&quot;: &quot;O003&quot;,
                &quot;idpaciente&quot;: &quot;2003&quot;,
                &quot;fecha&quot;: &quot;2025-01-21&quot;,
                &quot;hora&quot;: &quot;11:00:00&quot;,
                &quot;motivo&quot;: &quot;Colocacion de implante&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2003&quot;,
                    &quot;nompaciente&quot;: &quot;Carlos Soto&quot;,
                    &quot;direccion&quot;: &quot;Tambo&quot;,
                    &quot;telefono&quot;: &quot;989223344&quot;,
                    &quot;dni&quot;: 34567890,
                    &quot;correo&quot;: &quot;carlos.soto@outlook.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P004&quot;,
        &quot;idtratamiento&quot;: &quot;T004&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-13&quot;,
        &quot;importe&quot;: &quot;270&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T004&quot;,
            &quot;idcita&quot;: &quot;C004&quot;,
            &quot;descripcion&quot;: &quot;Blanqueamiento dental&quot;,
            &quot;costo&quot;: &quot;270&quot;,
            &quot;observaciones&quot;: &quot;Resultado esperado&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C004&quot;,
                &quot;idodontologo&quot;: &quot;O004&quot;,
                &quot;idpaciente&quot;: &quot;2004&quot;,
                &quot;fecha&quot;: &quot;2025-01-23&quot;,
                &quot;hora&quot;: &quot;12:00:00&quot;,
                &quot;motivo&quot;: &quot;Blanqueamiento dental&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2004&quot;,
                    &quot;nompaciente&quot;: &quot;Lucia Ramos&quot;,
                    &quot;direccion&quot;: &quot;Chupaca&quot;,
                    &quot;telefono&quot;: &quot;987778899&quot;,
                    &quot;dni&quot;: 45678901,
                    &quot;correo&quot;: &quot;lucia.ramos@gmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P005&quot;,
        &quot;idtratamiento&quot;: &quot;T005&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-14&quot;,
        &quot;importe&quot;: &quot;320&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T005&quot;,
            &quot;idcita&quot;: &quot;C005&quot;,
            &quot;descripcion&quot;: &quot;Tratamiento de encias&quot;,
            &quot;costo&quot;: &quot;320&quot;,
            &quot;observaciones&quot;: &quot;Buena evolucion&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C005&quot;,
                &quot;idodontologo&quot;: &quot;O005&quot;,
                &quot;idpaciente&quot;: &quot;2005&quot;,
                &quot;fecha&quot;: &quot;2025-02-14&quot;,
                &quot;hora&quot;: &quot;13:00:00&quot;,
                &quot;motivo&quot;: &quot;Tratamiento de encias&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2005&quot;,
                    &quot;nompaciente&quot;: &quot;Pedro Mendoza&quot;,
                    &quot;direccion&quot;: &quot;Chilca&quot;,
                    &quot;telefono&quot;: &quot;981112233&quot;,
                    &quot;dni&quot;: 56789012,
                    &quot;correo&quot;: &quot;pedro.mendoza@hotmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P006&quot;,
        &quot;idtratamiento&quot;: &quot;T006&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-15&quot;,
        &quot;importe&quot;: &quot;400&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T006&quot;,
            &quot;idcita&quot;: &quot;C006&quot;,
            &quot;descripcion&quot;: &quot;Extraccion de muela&quot;,
            &quot;costo&quot;: &quot;400&quot;,
            &quot;observaciones&quot;: &quot;Sin complicaciones&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C006&quot;,
                &quot;idodontologo&quot;: &quot;O006&quot;,
                &quot;idpaciente&quot;: &quot;2006&quot;,
                &quot;fecha&quot;: &quot;2025-02-15&quot;,
                &quot;hora&quot;: &quot;14:00:00&quot;,
                &quot;motivo&quot;: &quot;Extraccion de muela&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2006&quot;,
                    &quot;nompaciente&quot;: &quot;Ana Paredes&quot;,
                    &quot;direccion&quot;: &quot;Tambo&quot;,
                    &quot;telefono&quot;: &quot;982334455&quot;,
                    &quot;dni&quot;: 67890123,
                    &quot;correo&quot;: &quot;ana.paredes@live.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P007&quot;,
        &quot;idtratamiento&quot;: &quot;T007&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-16&quot;,
        &quot;importe&quot;: &quot;310&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T007&quot;,
            &quot;idcita&quot;: &quot;C007&quot;,
            &quot;descripcion&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
            &quot;costo&quot;: &quot;310&quot;,
            &quot;observaciones&quot;: &quot;Control en 6 meses&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C007&quot;,
                &quot;idodontologo&quot;: &quot;O007&quot;,
                &quot;idpaciente&quot;: &quot;2007&quot;,
                &quot;fecha&quot;: &quot;2025-03-06&quot;,
                &quot;hora&quot;: &quot;15:00:00&quot;,
                &quot;motivo&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
                &quot;estado&quot;: &quot;pendiente&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2007&quot;,
                    &quot;nompaciente&quot;: &quot;Jose Vargas&quot;,
                    &quot;direccion&quot;: &quot;Chilca&quot;,
                    &quot;telefono&quot;: &quot;983445566&quot;,
                    &quot;dni&quot;: 78901234,
                    &quot;correo&quot;: &quot;jose.vargas@gmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P008&quot;,
        &quot;idtratamiento&quot;: &quot;T008&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-17&quot;,
        &quot;importe&quot;: &quot;290&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T008&quot;,
            &quot;idcita&quot;: &quot;C008&quot;,
            &quot;descripcion&quot;: &quot;Protesis parcial&quot;,
            &quot;costo&quot;: &quot;290&quot;,
            &quot;observaciones&quot;: &quot;Buen ajuste&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C008&quot;,
                &quot;idodontologo&quot;: &quot;O008&quot;,
                &quot;idpaciente&quot;: &quot;2008&quot;,
                &quot;fecha&quot;: &quot;2025-03-17&quot;,
                &quot;hora&quot;: &quot;16:00:00&quot;,
                &quot;motivo&quot;: &quot;Protesis parcial&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2008&quot;,
                    &quot;nompaciente&quot;: &quot;Luisa Leon&quot;,
                    &quot;direccion&quot;: &quot;Chupaca&quot;,
                    &quot;telefono&quot;: &quot;984556677&quot;,
                    &quot;dni&quot;: 89012345,
                    &quot;correo&quot;: &quot;luisa.leon@yahoo.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P009&quot;,
        &quot;idtratamiento&quot;: &quot;T009&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-18&quot;,
        &quot;importe&quot;: &quot;330&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T009&quot;,
            &quot;idcita&quot;: &quot;C009&quot;,
            &quot;descripcion&quot;: &quot;Rehabilitacion total&quot;,
            &quot;costo&quot;: &quot;330&quot;,
            &quot;observaciones&quot;: &quot;Tratamiento largo&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C009&quot;,
                &quot;idodontologo&quot;: &quot;O009&quot;,
                &quot;idpaciente&quot;: &quot;2009&quot;,
                &quot;fecha&quot;: &quot;2025-03-28&quot;,
                &quot;hora&quot;: &quot;17:00:00&quot;,
                &quot;motivo&quot;: &quot;Rehabilitacion total&quot;,
                &quot;estado&quot;: &quot;pendiente&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2009&quot;,
                    &quot;nompaciente&quot;: &quot;Diego Huaman&quot;,
                    &quot;direccion&quot;: &quot;Tambo&quot;,
                    &quot;telefono&quot;: &quot;985667788&quot;,
                    &quot;dni&quot;: 90123456,
                    &quot;correo&quot;: &quot;diego.huaman@hotmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P010&quot;,
        &quot;idtratamiento&quot;: &quot;T010&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-19&quot;,
        &quot;importe&quot;: &quot;300&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T010&quot;,
            &quot;idcita&quot;: &quot;C010&quot;,
            &quot;descripcion&quot;: &quot;Limpieza general&quot;,
            &quot;costo&quot;: &quot;300&quot;,
            &quot;observaciones&quot;: &quot;Informe entregado&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C010&quot;,
                &quot;idodontologo&quot;: &quot;O001&quot;,
                &quot;idpaciente&quot;: &quot;2010&quot;,
                &quot;fecha&quot;: &quot;2025-04-10&quot;,
                &quot;hora&quot;: &quot;18:00:00&quot;,
                &quot;motivo&quot;: &quot;Limpieza general&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2010&quot;,
                    &quot;nompaciente&quot;: &quot;Rosa Churata&quot;,
                    &quot;direccion&quot;: &quot;Chilca&quot;,
                    &quot;telefono&quot;: &quot;986778899&quot;,
                    &quot;dni&quot;: 91234567,
                    &quot;correo&quot;: &quot;rosa.churata@gmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P011&quot;,
        &quot;idtratamiento&quot;: &quot;T011&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-20&quot;,
        &quot;importe&quot;: &quot;300&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T011&quot;,
            &quot;idcita&quot;: &quot;C011&quot;,
            &quot;descripcion&quot;: &quot;Limpieza general&quot;,
            &quot;costo&quot;: &quot;300&quot;,
            &quot;observaciones&quot;: &quot;Requiere seguimiento&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C011&quot;,
                &quot;idodontologo&quot;: &quot;O001&quot;,
                &quot;idpaciente&quot;: &quot;2011&quot;,
                &quot;fecha&quot;: &quot;2025-04-15&quot;,
                &quot;hora&quot;: &quot;08:00:00&quot;,
                &quot;motivo&quot;: &quot;Limpieza general&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2011&quot;,
                    &quot;nompaciente&quot;: &quot;Valeria Salazar&quot;,
                    &quot;direccion&quot;: &quot;Tambo&quot;,
                    &quot;telefono&quot;: &quot;987123456&quot;,
                    &quot;dni&quot;: 92345678,
                    &quot;correo&quot;: &quot;valeria.salazar@gmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P012&quot;,
        &quot;idtratamiento&quot;: &quot;T012&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-21&quot;,
        &quot;importe&quot;: &quot;280&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T012&quot;,
            &quot;idcita&quot;: &quot;C012&quot;,
            &quot;descripcion&quot;: &quot;Tratamiento de caries&quot;,
            &quot;costo&quot;: &quot;280&quot;,
            &quot;observaciones&quot;: &quot;Caries profundas tratadas&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C012&quot;,
                &quot;idodontologo&quot;: &quot;O002&quot;,
                &quot;idpaciente&quot;: &quot;2012&quot;,
                &quot;fecha&quot;: &quot;2025-04-16&quot;,
                &quot;hora&quot;: &quot;09:00:00&quot;,
                &quot;motivo&quot;: &quot;Tratamiento de caries&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2012&quot;,
                    &quot;nompaciente&quot;: &quot;Andres Huerta&quot;,
                    &quot;direccion&quot;: &quot;Chilca&quot;,
                    &quot;telefono&quot;: &quot;988234567&quot;,
                    &quot;dni&quot;: 93456789,
                    &quot;correo&quot;: &quot;andres.huerta@yahoo.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P013&quot;,
        &quot;idtratamiento&quot;: &quot;T013&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-22&quot;,
        &quot;importe&quot;: &quot;350&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T013&quot;,
            &quot;idcita&quot;: &quot;C013&quot;,
            &quot;descripcion&quot;: &quot;Colocacion de implante&quot;,
            &quot;costo&quot;: &quot;350&quot;,
            &quot;observaciones&quot;: &quot;Buen proceso de cicatrizaci&oacute;n&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C013&quot;,
                &quot;idodontologo&quot;: &quot;O003&quot;,
                &quot;idpaciente&quot;: &quot;2013&quot;,
                &quot;fecha&quot;: &quot;2025-04-17&quot;,
                &quot;hora&quot;: &quot;10:00:00&quot;,
                &quot;motivo&quot;: &quot;Colocacion de implante&quot;,
                &quot;estado&quot;: &quot;pendiente&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2013&quot;,
                    &quot;nompaciente&quot;: &quot;Camila Meza&quot;,
                    &quot;direccion&quot;: &quot;Chupaca&quot;,
                    &quot;telefono&quot;: &quot;989345678&quot;,
                    &quot;dni&quot;: 94567890,
                    &quot;correo&quot;: &quot;camila.meza@outlook.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P014&quot;,
        &quot;idtratamiento&quot;: &quot;T014&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-23&quot;,
        &quot;importe&quot;: &quot;270&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T014&quot;,
            &quot;idcita&quot;: &quot;C014&quot;,
            &quot;descripcion&quot;: &quot;Blanqueamiento dental&quot;,
            &quot;costo&quot;: &quot;270&quot;,
            &quot;observaciones&quot;: &quot;Color uniforme alcanzado&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C014&quot;,
                &quot;idodontologo&quot;: &quot;O004&quot;,
                &quot;idpaciente&quot;: &quot;2014&quot;,
                &quot;fecha&quot;: &quot;2025-04-18&quot;,
                &quot;hora&quot;: &quot;11:00:00&quot;,
                &quot;motivo&quot;: &quot;Blanqueamiento dental&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2014&quot;,
                    &quot;nompaciente&quot;: &quot;Sebastian Poma&quot;,
                    &quot;direccion&quot;: &quot;Tambo&quot;,
                    &quot;telefono&quot;: &quot;987456789&quot;,
                    &quot;dni&quot;: 95678901,
                    &quot;correo&quot;: &quot;sebastian.poma@gmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P015&quot;,
        &quot;idtratamiento&quot;: &quot;T015&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-24&quot;,
        &quot;importe&quot;: &quot;320&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T015&quot;,
            &quot;idcita&quot;: &quot;C015&quot;,
            &quot;descripcion&quot;: &quot;Tratamiento de encias&quot;,
            &quot;costo&quot;: &quot;320&quot;,
            &quot;observaciones&quot;: &quot;Enc&iacute;as desinflamadas&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C015&quot;,
                &quot;idodontologo&quot;: &quot;O005&quot;,
                &quot;idpaciente&quot;: &quot;2015&quot;,
                &quot;fecha&quot;: &quot;2025-04-19&quot;,
                &quot;hora&quot;: &quot;12:00:00&quot;,
                &quot;motivo&quot;: &quot;Tratamiento de encias&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2015&quot;,
                    &quot;nompaciente&quot;: &quot;Daniela Cruz&quot;,
                    &quot;direccion&quot;: &quot;Chilca&quot;,
                    &quot;telefono&quot;: &quot;988567890&quot;,
                    &quot;dni&quot;: 96789012,
                    &quot;correo&quot;: &quot;daniela.cruz@hotmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P016&quot;,
        &quot;idtratamiento&quot;: &quot;T016&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-25&quot;,
        &quot;importe&quot;: &quot;400&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T016&quot;,
            &quot;idcita&quot;: &quot;C016&quot;,
            &quot;descripcion&quot;: &quot;Extraccion de muela&quot;,
            &quot;costo&quot;: &quot;400&quot;,
            &quot;observaciones&quot;: &quot;Extracci&oacute;n sin dolor&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C016&quot;,
                &quot;idodontologo&quot;: &quot;O006&quot;,
                &quot;idpaciente&quot;: &quot;2016&quot;,
                &quot;fecha&quot;: &quot;2025-04-20&quot;,
                &quot;hora&quot;: &quot;13:00:00&quot;,
                &quot;motivo&quot;: &quot;Extraccion de muela&quot;,
                &quot;estado&quot;: &quot;pendiente&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2016&quot;,
                    &quot;nompaciente&quot;: &quot;Matias Rojas&quot;,
                    &quot;direccion&quot;: &quot;Chupaca&quot;,
                    &quot;telefono&quot;: &quot;989678901&quot;,
                    &quot;dni&quot;: 97890123,
                    &quot;correo&quot;: &quot;matias.rojas@live.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P017&quot;,
        &quot;idtratamiento&quot;: &quot;T017&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-26&quot;,
        &quot;importe&quot;: &quot;310&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T017&quot;,
            &quot;idcita&quot;: &quot;C017&quot;,
            &quot;descripcion&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
            &quot;costo&quot;: &quot;310&quot;,
            &quot;observaciones&quot;: &quot;Dientes protegidos&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C017&quot;,
                &quot;idodontologo&quot;: &quot;O007&quot;,
                &quot;idpaciente&quot;: &quot;2017&quot;,
                &quot;fecha&quot;: &quot;2025-04-21&quot;,
                &quot;hora&quot;: &quot;14:00:00&quot;,
                &quot;motivo&quot;: &quot;Aplicacion de fl&uacute;or&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2017&quot;,
                    &quot;nompaciente&quot;: &quot;Jimena Aguilar&quot;,
                    &quot;direccion&quot;: &quot;Tambo&quot;,
                    &quot;telefono&quot;: &quot;987789012&quot;,
                    &quot;dni&quot;: 98901234,
                    &quot;correo&quot;: &quot;jimena.aguilar@gmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P018&quot;,
        &quot;idtratamiento&quot;: &quot;T018&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-27&quot;,
        &quot;importe&quot;: &quot;290&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T018&quot;,
            &quot;idcita&quot;: &quot;C018&quot;,
            &quot;descripcion&quot;: &quot;Protesis parcial&quot;,
            &quot;costo&quot;: &quot;290&quot;,
            &quot;observaciones&quot;: &quot;Buena adaptaci&oacute;n&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C018&quot;,
                &quot;idodontologo&quot;: &quot;O008&quot;,
                &quot;idpaciente&quot;: &quot;2018&quot;,
                &quot;fecha&quot;: &quot;2025-04-22&quot;,
                &quot;hora&quot;: &quot;15:00:00&quot;,
                &quot;motivo&quot;: &quot;Protesis parcial&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2018&quot;,
                    &quot;nompaciente&quot;: &quot;Alejandro Paredes&quot;,
                    &quot;direccion&quot;: &quot;Chilca&quot;,
                    &quot;telefono&quot;: &quot;988890123&quot;,
                    &quot;dni&quot;: 99012345,
                    &quot;correo&quot;: &quot;alejandro.paredes@yahoo.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P019&quot;,
        &quot;idtratamiento&quot;: &quot;T019&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-28&quot;,
        &quot;importe&quot;: &quot;330&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T019&quot;,
            &quot;idcita&quot;: &quot;C019&quot;,
            &quot;descripcion&quot;: &quot;Rehabilitacion total&quot;,
            &quot;costo&quot;: &quot;330&quot;,
            &quot;observaciones&quot;: &quot;En progreso&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C019&quot;,
                &quot;idodontologo&quot;: &quot;O009&quot;,
                &quot;idpaciente&quot;: &quot;2019&quot;,
                &quot;fecha&quot;: &quot;2025-04-23&quot;,
                &quot;hora&quot;: &quot;16:00:00&quot;,
                &quot;motivo&quot;: &quot;Rehabilitacion total&quot;,
                &quot;estado&quot;: &quot;pendiente&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2019&quot;,
                    &quot;nompaciente&quot;: &quot;Lucero Mendoza&quot;,
                    &quot;direccion&quot;: &quot;Chupaca&quot;,
                    &quot;telefono&quot;: &quot;989901234&quot;,
                    &quot;dni&quot;: 90123456,
                    &quot;correo&quot;: &quot;lucero.mendoza@outlook.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P020&quot;,
        &quot;idtratamiento&quot;: &quot;T020&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-29&quot;,
        &quot;importe&quot;: &quot;300&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T020&quot;,
            &quot;idcita&quot;: &quot;C020&quot;,
            &quot;descripcion&quot;: &quot;Rehabilitacion total&quot;,
            &quot;costo&quot;: &quot;330&quot;,
            &quot;observaciones&quot;: &quot;Sin sarro residual&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C020&quot;,
                &quot;idodontologo&quot;: &quot;O009&quot;,
                &quot;idpaciente&quot;: &quot;2020&quot;,
                &quot;fecha&quot;: &quot;2025-04-24&quot;,
                &quot;hora&quot;: &quot;17:00:00&quot;,
                &quot;motivo&quot;: &quot;Rehabilitacion total&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2020&quot;,
                    &quot;nompaciente&quot;: &quot;Renzo Gutierrez&quot;,
                    &quot;direccion&quot;: &quot;Tambo&quot;,
                    &quot;telefono&quot;: &quot;987012345&quot;,
                    &quot;dni&quot;: 91234567,
                    &quot;correo&quot;: &quot;renzo.gutierrez@gmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P021&quot;,
        &quot;idtratamiento&quot;: &quot;T021&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-30&quot;,
        &quot;importe&quot;: &quot;280&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T021&quot;,
            &quot;idcita&quot;: &quot;C021&quot;,
            &quot;descripcion&quot;: &quot;Limpieza general&quot;,
            &quot;costo&quot;: &quot;300&quot;,
            &quot;observaciones&quot;: &quot;Recuperaci&oacute;n favorable&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C021&quot;,
                &quot;idodontologo&quot;: &quot;O001&quot;,
                &quot;idpaciente&quot;: &quot;2021&quot;,
                &quot;fecha&quot;: &quot;2025-04-25&quot;,
                &quot;hora&quot;: &quot;08:30:00&quot;,
                &quot;motivo&quot;: &quot;Limpieza general&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2021&quot;,
                    &quot;nompaciente&quot;: &quot;Fiorella Ramos&quot;,
                    &quot;direccion&quot;: &quot;Chilca&quot;,
                    &quot;telefono&quot;: &quot;988123456&quot;,
                    &quot;dni&quot;: 92345678,
                    &quot;correo&quot;: &quot;fiorella.ramos@hotmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P022&quot;,
        &quot;idtratamiento&quot;: &quot;T022&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-07-31&quot;,
        &quot;importe&quot;: &quot;350&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T022&quot;,
            &quot;idcita&quot;: &quot;C022&quot;,
            &quot;descripcion&quot;: &quot;Tratamiento de caries&quot;,
            &quot;costo&quot;: &quot;280&quot;,
            &quot;observaciones&quot;: &quot;Post-operatorio estable&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C022&quot;,
                &quot;idodontologo&quot;: &quot;O002&quot;,
                &quot;idpaciente&quot;: &quot;2022&quot;,
                &quot;fecha&quot;: &quot;2025-04-26&quot;,
                &quot;hora&quot;: &quot;09:30:00&quot;,
                &quot;motivo&quot;: &quot;Tratamiento de caries&quot;,
                &quot;estado&quot;: &quot;pendiente&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2022&quot;,
                    &quot;nompaciente&quot;: &quot;Santiago Quispe&quot;,
                    &quot;direccion&quot;: &quot;Chupaca&quot;,
                    &quot;telefono&quot;: &quot;989234567&quot;,
                    &quot;dni&quot;: 93456789,
                    &quot;correo&quot;: &quot;santiago.quispe@live.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P023&quot;,
        &quot;idtratamiento&quot;: &quot;T023&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-08-01&quot;,
        &quot;importe&quot;: &quot;270&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T023&quot;,
            &quot;idcita&quot;: &quot;C023&quot;,
            &quot;descripcion&quot;: &quot;Colocacion de implante&quot;,
            &quot;costo&quot;: &quot;350&quot;,
            &quot;observaciones&quot;: &quot;Satisfacci&oacute;n del paciente&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C023&quot;,
                &quot;idodontologo&quot;: &quot;O003&quot;,
                &quot;idpaciente&quot;: &quot;2023&quot;,
                &quot;fecha&quot;: &quot;2025-04-27&quot;,
                &quot;hora&quot;: &quot;10:30:00&quot;,
                &quot;motivo&quot;: &quot;Colocacion de implante&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2023&quot;,
                    &quot;nompaciente&quot;: &quot;Melany Torres&quot;,
                    &quot;direccion&quot;: &quot;Tambo&quot;,
                    &quot;telefono&quot;: &quot;987345678&quot;,
                    &quot;dni&quot;: 94567890,
                    &quot;correo&quot;: &quot;melany.torres@gmail.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P024&quot;,
        &quot;idtratamiento&quot;: &quot;T024&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-08-02&quot;,
        &quot;importe&quot;: &quot;320&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T024&quot;,
            &quot;idcita&quot;: &quot;C024&quot;,
            &quot;descripcion&quot;: &quot;Blanqueamiento dental&quot;,
            &quot;costo&quot;: &quot;270&quot;,
            &quot;observaciones&quot;: &quot;Tratamiento preventivo&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C024&quot;,
                &quot;idodontologo&quot;: &quot;O004&quot;,
                &quot;idpaciente&quot;: &quot;2024&quot;,
                &quot;fecha&quot;: &quot;2025-04-28&quot;,
                &quot;hora&quot;: &quot;11:30:00&quot;,
                &quot;motivo&quot;: &quot;Blanqueamiento dental&quot;,
                &quot;estado&quot;: &quot;pendiente&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2024&quot;,
                    &quot;nompaciente&quot;: &quot;Gonzalo Huam&aacute;n&quot;,
                    &quot;direccion&quot;: &quot;Chilca&quot;,
                    &quot;telefono&quot;: &quot;988456789&quot;,
                    &quot;dni&quot;: 95678901,
                    &quot;correo&quot;: &quot;gonzalo.huaman@yahoo.com&quot;
                }
            }
        }
    },
    {
        &quot;idpago&quot;: &quot;P025&quot;,
        &quot;idtratamiento&quot;: &quot;T025&quot;,
        &quot;cuota&quot;: 1,
        &quot;fecha&quot;: &quot;2025-08-03&quot;,
        &quot;importe&quot;: &quot;400&quot;,
        &quot;tratamiento&quot;: {
            &quot;idtratamiento&quot;: &quot;T025&quot;,
            &quot;idcita&quot;: &quot;C025&quot;,
            &quot;descripcion&quot;: &quot;Tratamiento de encias&quot;,
            &quot;costo&quot;: &quot;320&quot;,
            &quot;observaciones&quot;: &quot;Extracci&oacute;n de muela del juicio&quot;,
            &quot;cita&quot;: {
                &quot;idcita&quot;: &quot;C025&quot;,
                &quot;idodontologo&quot;: &quot;O005&quot;,
                &quot;idpaciente&quot;: &quot;2025&quot;,
                &quot;fecha&quot;: &quot;2025-04-29&quot;,
                &quot;hora&quot;: &quot;12:30:00&quot;,
                &quot;motivo&quot;: &quot;Tratamiento de encias&quot;,
                &quot;estado&quot;: &quot;atendido&quot;,
                &quot;paciente&quot;: {
                    &quot;idpaciente&quot;: &quot;2025&quot;,
                    &quot;nompaciente&quot;: &quot;Karla Villanueva&quot;,
                    &quot;direccion&quot;: &quot;Chupaca&quot;,
                    &quot;telefono&quot;: &quot;989567890&quot;,
                    &quot;dni&quot;: 96789012,
                    &quot;correo&quot;: &quot;karla.villanueva@outlook.com&quot;
                }
            }
        }
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-pagos" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-pagos"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-pagos"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-pagos" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-pagos">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-pagos" data-method="GET"
      data-path="api/pagos"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-pagos', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-pagos"
                    onclick="tryItOut('GETapi-pagos');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-pagos"
                    onclick="cancelTryOut('GETapi-pagos');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-pagos"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/pagos</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-pagos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-pagos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-pagos">POST api/pagos</h2>

<p>
</p>



<span id="example-requests-POSTapi-pagos">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/pagos" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"idpago\": \"bngz\",
    \"idtratamiento\": \"miyv\",
    \"cuota\": 16,
    \"fecha\": \"2026-07-24T19:27:56\",
    \"importe\": 93
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/pagos"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "idpago": "bngz",
    "idtratamiento": "miyv",
    "cuota": 16,
    "fecha": "2026-07-24T19:27:56",
    "importe": 93
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-pagos">
</span>
<span id="execution-results-POSTapi-pagos" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-pagos"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-pagos"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-pagos" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-pagos">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-pagos" data-method="POST"
      data-path="api/pagos"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-pagos', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-pagos"
                    onclick="tryItOut('POSTapi-pagos');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-pagos"
                    onclick="cancelTryOut('POSTapi-pagos');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-pagos"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/pagos</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-pagos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-pagos"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idpago</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="idpago"                data-endpoint="POSTapi-pagos"
               value="bngz"
               data-component="body">
    <br>
<p>Must not be greater than 4 characters. Example: <code>bngz</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idtratamiento</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="idtratamiento"                data-endpoint="POSTapi-pagos"
               value="miyv"
               data-component="body">
    <br>
<p>Must not be greater than 4 characters. Example: <code>miyv</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cuota</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="cuota"                data-endpoint="POSTapi-pagos"
               value="16"
               data-component="body">
    <br>
<p>Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>fecha</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="fecha"                data-endpoint="POSTapi-pagos"
               value="2026-07-24T19:27:56"
               data-component="body">
    <br>
<p>Must be a valid date. Example: <code>2026-07-24T19:27:56</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>importe</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="importe"                data-endpoint="POSTapi-pagos"
               value="93"
               data-component="body">
    <br>
<p>Must be at least 101. Example: <code>93</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-pagos--id-">GET api/pagos/{id}</h2>

<p>
</p>



<span id="example-requests-GETapi-pagos--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/pagos/P001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/pagos/P001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-pagos--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;idpago&quot;: &quot;P001&quot;,
    &quot;idtratamiento&quot;: &quot;T001&quot;,
    &quot;cuota&quot;: 1,
    &quot;fecha&quot;: &quot;2025-07-10&quot;,
    &quot;importe&quot;: &quot;300&quot;,
    &quot;tratamiento&quot;: {
        &quot;idtratamiento&quot;: &quot;T001&quot;,
        &quot;idcita&quot;: &quot;C001&quot;,
        &quot;descripcion&quot;: &quot;Limpieza general&quot;,
        &quot;costo&quot;: &quot;300&quot;,
        &quot;observaciones&quot;: &quot;Ninguna observacion&quot;,
        &quot;cita&quot;: {
            &quot;idcita&quot;: &quot;C001&quot;,
            &quot;idodontologo&quot;: &quot;O001&quot;,
            &quot;idpaciente&quot;: &quot;2001&quot;,
            &quot;fecha&quot;: &quot;2025-01-10&quot;,
            &quot;hora&quot;: &quot;09:00:00&quot;,
            &quot;motivo&quot;: &quot;Limpieza general&quot;,
            &quot;estado&quot;: &quot;atendido&quot;,
            &quot;paciente&quot;: {
                &quot;idpaciente&quot;: &quot;2001&quot;,
                &quot;nompaciente&quot;: &quot;Juan Torres&quot;,
                &quot;direccion&quot;: &quot;Tambo&quot;,
                &quot;telefono&quot;: &quot;987654321&quot;,
                &quot;dni&quot;: 12345678,
                &quot;correo&quot;: &quot;juan.torres@gmail.com&quot;
            }
        }
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-pagos--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-pagos--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-pagos--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-pagos--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-pagos--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-pagos--id-" data-method="GET"
      data-path="api/pagos/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-pagos--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-pagos--id-"
                    onclick="tryItOut('GETapi-pagos--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-pagos--id-"
                    onclick="cancelTryOut('GETapi-pagos--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-pagos--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/pagos/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-pagos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-pagos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-pagos--id-"
               value="P001"
               data-component="url">
    <br>
<p>The ID of the pago. Example: <code>P001</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-pagos--id-">PUT api/pagos/{id}</h2>

<p>
</p>



<span id="example-requests-PUTapi-pagos--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/pagos/P001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"idtratamiento\": \"bngz\",
    \"cuota\": 16,
    \"fecha\": \"2026-07-24T19:27:56\",
    \"importe\": 93
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/pagos/P001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "idtratamiento": "bngz",
    "cuota": 16,
    "fecha": "2026-07-24T19:27:56",
    "importe": 93
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-pagos--id-">
</span>
<span id="execution-results-PUTapi-pagos--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-pagos--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-pagos--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-pagos--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-pagos--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-pagos--id-" data-method="PUT"
      data-path="api/pagos/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-pagos--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-pagos--id-"
                    onclick="tryItOut('PUTapi-pagos--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-pagos--id-"
                    onclick="cancelTryOut('PUTapi-pagos--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-pagos--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/pagos/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/pagos/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-pagos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-pagos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-pagos--id-"
               value="P001"
               data-component="url">
    <br>
<p>The ID of the pago. Example: <code>P001</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>idtratamiento</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="idtratamiento"                data-endpoint="PUTapi-pagos--id-"
               value="bngz"
               data-component="body">
    <br>
<p>Must not be greater than 4 characters. Example: <code>bngz</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cuota</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="cuota"                data-endpoint="PUTapi-pagos--id-"
               value="16"
               data-component="body">
    <br>
<p>Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>fecha</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="fecha"                data-endpoint="PUTapi-pagos--id-"
               value="2026-07-24T19:27:56"
               data-component="body">
    <br>
<p>Must be a valid date. Example: <code>2026-07-24T19:27:56</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>importe</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="importe"                data-endpoint="PUTapi-pagos--id-"
               value="93"
               data-component="body">
    <br>
<p>Must be at least 101. Example: <code>93</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-pagos--id-">DELETE api/pagos/{id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-pagos--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/pagos/P001" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/pagos/P001"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-pagos--id-">
</span>
<span id="execution-results-DELETEapi-pagos--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-pagos--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-pagos--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-pagos--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-pagos--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-pagos--id-" data-method="DELETE"
      data-path="api/pagos/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-pagos--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-pagos--id-"
                    onclick="tryItOut('DELETEapi-pagos--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-pagos--id-"
                    onclick="cancelTryOut('DELETEapi-pagos--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-pagos--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/pagos/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-pagos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-pagos--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-pagos--id-"
               value="P001"
               data-component="url">
    <br>
<p>The ID of the pago. Example: <code>P001</code></p>
            </div>
                    </form>




    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
