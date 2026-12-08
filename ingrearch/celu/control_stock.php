<?php include "conexion.php"; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IngreAr - Carga Celular</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <style>
        /* Ajustes específicos de usabilidad móvil sobre tus estilos base */
        @media (max-width: 768px) {
            main {
                margin: 0.5rem auto;
                padding: 0 0.75rem;
            }
            .panel-formulario {
                padding: 1.25rem 1rem;
            }
            /* Inputs más altos para que sea fácil tocarlos con el dedo */
            .form-group input, .form-group select, .radio-group label {
                padding: 0.85rem !important;
                font-size: 1.1rem !important;
            }
            /* Botones de acción grandes y accesibles */
            .btn-mobile-contenedor {
                display: flex;
                gap: 1rem;
                margin-top: 2rem;
            }
            .btn-mobile {
                padding: 1rem !important;
                font-size: 1.1rem !important;
                text-align: center;
                flex: 1;
            }
        }

        /* Selector de formato estilo botones grandes */
        .radio-group {
            display: flex;
            gap: 1rem;
            margin-top: 0.3rem;
        }
        .radio-item {
            flex: 1;
            position: relative;
        }
        .radio-item input[type="radio"] {
            display: none;
        }
        .radio-item label {
            display: block;
            background-color: #f4f5f7;
            border: 2px solid #ccc;
            border-radius: 4px;
            padding: 0.6rem;
            text-align: center;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .radio-item input[type="radio"]:checked + label {
            border-color: var(--color-stock);
            background-color: #e3f2fd;
            color: #0d47a1;
        }
    </style>
</head>
<body>

    <header>
        <div class="nav-container">
            <div class="logo">IngreAr</div>
            <a href="index3.html" class="btn-volver">Volver</a>
        </div>
    </header>

    <main>
        <div class="contenido-layout">
            
            <section id="pantalla" class="panel-formulario">
                <h3>Conteo de Stock</h3>
                <form action="#" method="POST">
                    <div class="form-group">
                        <label for="lote">Fecha</label>
                        <input type="tel" id="fecha" name="fecha" maxlength="8" required>
                    </div>
                    <div class="form-group">
                        <label for="producto">Producto</label>
                        <select id="producto" name="producto" required>
                            
                            <option value="Seleccionar" selected>Seleccionar</option>
                            <option value="Globe 19110">Globe 19110</option>
                            <option value="Globe 19150">Globe 19150</option>
                            <option value="Globe 19210">Globe 19210</option>
                            <option value="Farmal MD15">Farmal MD15</option>
                            <option value="Farmal 3400">Farmal 3400</option>
                            <option value="Farmal 3404">Farmal 3404</option>
                            <option value="Amidex 19110">Amidex 19110</option>
                            <option value="Amidex 19010">Amidex 19010</option>
                            <option value="Buffalo 19010">Buffalo 19010</option>
                            <option value="Buffalo 19110">Buffalo 19110</option>
                            <option value="Amisol">Amisol</option>
                            <option value="Fluidex 50310">Fluidex 50310</option>
                            <option value="Fluidex 50610">Fluidex 50610</option>
                            <option value="Fluidex 50710">Fluidex 50710</option>
                            <option value="Optibond">Optibond</option>
                            <option value="Penetrose">Penetrose</option>
                            <option value="Aceite">Aceite</option>
                            <option value="Mr color">Mr Color</option>
                            
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Formato</label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" id="base4" name="formato" value="base4">
                                <label for="base4" onclick="base4()">Base 4</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" id="base5" name="formato" value="base5">
                                <label for="base5" onclick="base5()">Base 5</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" id="bolsones" name="formato" value="bolsones">
                                <label for="bolsones" onclick="bolsones()">Bolsones</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="lote">Lote</label>
                        <input type="tel" id="lote" name="lote" maxlength="8" value="" required pattern="[0-9]*" placeholder="Ej: 36536545">
                    </div>

                    <div class="form-group">
                        <label for="pallets">Cantidad Pallets</label>
                        <input type="tel" id="cantidad_pallets" name="pallets" maxlength="2" value="" required pattern="[0-9]*" placeholder="28">
                    </div>
                    
                    <div class="form-group">
                        <label for="bolsas">Bolsas/kg</label>
                        <select id="bolsas" name="bolsas" required>
                            <option value="Seleccionar" selected>Seleccionar</option>
                            <option value="x30">x30</option>
                            <option value="x35">x35</option>
                            <option value="x40">x40</option>
                            <option value="x50">x50</option> 
                            <option value="x55">x55</option> 
                            <option value="x500kg">x500kg</option> 
                            <option value="x600kg">x600kg</option>                          
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="bolsas">Saldo</label>
                        <input type="tel" id="saldo" name="saldo" maxlength="2" value="" required pattern="[0-9]*" placeholder="11">
                    </div>

                    <div class="form-group">
                        <label for="calle">Calle / Ubicación</label>
                        <input type="tel" id="calle" name="calle" maxlength="2" value="" required pattern="[0-9]*" placeholder="9-79">
                    </div>

                    <div class="btn-mobile-contenedor">
														
                        <button type="button" class="btn-accion stock btn-mobile" onclick="hola()">Aceptar</button> <!--ACEPTAR-->
                        <button type="reset" class="btn-submit btn-mobile">Cancelar</button> <!--CANCELAR-->
                    </div>

                </form>
														<center>
											<form method="POST" action="http://181.230.38.150/control_stock.php" style="display: none;">	<!--style="display: none;-->
												<input type="text" id="fecha2" name="fecha" value="6/6/6" placeholder="Fecha" required><br>
												<input type="text" id="producto2" name="producto" value="producto" required><br>
												<input type="text" id="formato2" name="formato" value="formato" required><br> 
												<input type="text" id="cantidad_pallets2" name="cantidad_pallets" value="" required><br> 
												<input type="text" id="bolsas2" name="bolsas" value="" required><br>
												<input type="text" id="saldo2" name="saldo" value="" required><br> 
												<input type="text" id="lote2" name="lote" value="" required><br> 
												<input type="text" id="calle2" name="calle" value="" required><br> 
												<button type="submit" class="btn-accion stock btn-mobile" id="submitK" >Aceptar</button> <!--ENVIAR FORMULARIO-->
												<button class="btn-enviar" type="button" onclick="hola()">cargar</button>
											</form>
												
														</center>
            </section>

            <section class="todos">
                <div class="todos">
                    <h3 onclick="todos()"><button class="btn-accion stock btn-mobile">Ver todos</button></h3>
                </div>
                <div class="" class="todos">
                    <table id="todos" style="display: none;" class="todos">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Producto</th>
                                <th>Formato</th>
                                <th>Cant.Pall</th>
                                <th>Cant.Bols</th>
                                <th>Saldo</th>
                                <th>Lote</th>
                                <th>Calle</th>
                            </tr>
                        </thead>
                        <tbody>
													<?php
								$sql = "SELECT fecha, producto, formato, cantidad_pallets, bolsas, saldo, lote, calle FROM stock";
								$resultado = $conn->query($sql);

								if ($resultado->num_rows > 0) {
									while ($fila = $resultado->fetch_assoc()) {
										echo "<tr>";
										echo "<td>" . $fila["fecha"] . "</td>";
										echo "<td>" . $fila["producto"] . "</td>";
										echo "<td>" . $fila["formato"] . "</td>";
										echo "<td>" . $fila["cantidad_pallets"] . "</td>";
										echo "<td>" . $fila["bolsas"] . "</td>";
										echo "<td>" . $fila["saldo"] . "</td>";
										echo "<td>" . $fila["lote"] . "</td>";
										echo "<td>" . $fila["calle"] . "</td>";
										
										echo "</tr>";
									}
								} else {
									echo "<tr><td colspan='3'>No hay datos</td></tr>";
								}

								$conn->close();
								?>
						</tbody>
                    </table>
                </div>
            </section>

        </div>
    </main>
</body>
<script>

window.addEventListener('load', function() {
    const params = new URLSearchParams(window.location.search);

    params.forEach((valor, nombre) => {
        const valorLimpio = valor.replace(/^"|"$/g, '').trim();
        const nombreCampo = nombre.replace(/2$/, '');

        if (nombreCampo.toLowerCase() === 'formato') {
            const idRadio = valorLimpio.toLowerCase().replace(/\s+/g, '');
            const radio = document.getElementById(idRadio);

            if (radio) {
                radio.checked = true;
            }

            // 1. Llamamos directamente a la función según el formato
            if (idRadio === 'base4' && typeof base4 === 'function') base4();
            if (idRadio === 'base5' && typeof base5 === 'function') base5();
            if (idRadio === 'bolsones' && typeof bolsones === 'function') bolsones();

            // 2. Deshabilitamos todos los radios
            document.querySelectorAll('input[name="formato"]').forEach(r => {
                r.disabled = true;
            });

            // 3. Bloqueamos todos los labels para que no respondan a futuros clics
            document.querySelectorAll('.radio-group label').forEach(lbl => {
                lbl.removeAttribute('onclick');
                lbl.onclick = null;
                lbl.style.pointerEvents = 'none';
                lbl.style.opacity = '0.6';
            });
            return;
        }

        const campo = document.querySelector(`[name="${nombre}"], [name="${nombreCampo}"], [name="${nombreCampo.toLowerCase()}"]`);
        if (campo) {
            campo.value = valorLimpio;
            campo.disabled = true;
        }
    });
});
	
function getFechaActual() {
  const hoy = new Date();
  const dia = String(hoy.getDate()).padStart(2, '0');
  const mes = String(hoy.getMonth() + 1).padStart(2, '0');
  const anio = hoy.getFullYear();
  return `${anio}-${mes}-${dia}`;
  
}

// Esperar a que el DOM esté listo
	document.addEventListener('DOMContentLoaded', () => {
	document.getElementById('fecha').value = getFechaActual();
	document.getElementById('fecha2').value = getFechaActual();
});
function hola() {
		const op1 = document.getElementById('fecha').value;
		const op2 = document.getElementById('producto').value;
		//const op3 = document.getElementById('formato').value;
		const op4 = document.getElementById('cantidad_pallets').value;
		const op5 = document.getElementById('saldo').value;
		const op6 = document.getElementById('lote').value;
		const op7 = document.getElementById('calle').value;
		const bols = document.getElementById('bolsas').value;
		
		
		document.getElementById('fecha2').value = op1; 
		document.getElementById('producto2').value = op2; 
		
		document.getElementById('cantidad_pallets2').value = op4; 
		document.getElementById('bolsas2').value = bols; 
		document.getElementById('saldo2').value = op5; 
		document.getElementById('lote2').value = op6; 
		document.getElementById('calle2').value = op7;
		
		revisar();	
}
function revisar(){

		const x1 = document.getElementById('producto2').value;
		const x2 = document.getElementById('formato2').value;
		const x3 = document.getElementById('cantidad_pallets2').value;
		const x4 = document.getElementById('bolsas2').value;
		const x5 = document.getElementById('saldo2').value;
		const x6 = document.getElementById('lote2').value;
		const x7 = document.getElementById('calle2').value;
				if ((x1 == "Seleccionar") || (x2 == "formato") || (x3 == "") || (x4 == "Seleccionar") || (x5 == "") || (x6 == "") || (x7 == "")) {
				alert("Revisar los datos cargados.");
				} else {boton_enviar()}
}
function base4() {
		document.getElementById('formato2').value = "base 4"; 		
}
function base5() {
		document.getElementById('formato2').value = "base 5"; 		
}
function bolsones() {
		document.getElementById('formato2').value = "bolsones"; 		
}
function boton_enviar() {
		const boton = document.getElementById('submitK');
		boton.click();
}   
function todos() {
		document.getElementById('pantalla').style.display = "none";
		document.getElementById('todos').style.display = "block";
}   
</script>
</html>
