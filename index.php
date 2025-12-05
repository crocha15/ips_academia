<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPS ACADEMIA</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>

    <header>
        <nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-primary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#inicio">IPS ACADEMIA</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="btn-inicio"><a class="nav-link active" href="#inicio">Inicio</a></li>
                        <li class="btn-doctores"><a class="nav-link" href="#doctores">Doctores</a></li>
                        <li class="btn-pacientes"><a class="nav-link" href="#pacientes">Pacientes</a></li>
                        <li class="btn-enfermedades"><a class="nav-link" href="#enfermedades">Enfermedades</a></li>
                    </ul>
                </div>

                <div class="buscar_paciente w-50">
                    <form action="buscar_historial.php" class="d-flex" role="search">
                        <input class="form-control me-2" type="search" placeholder="cedula paciente...">
                        <button class="btn btn-outline-light w-50" type="submit">Buscar Historial</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>


    <!-- inicio -->
    <section id="inicio" class="section">

        <div class="container mt-5">
            <div class="jumbotron">
                <h1 class="display-4">Bienvenido a IPS ACADEMIA</h1>
                <p class="lead">Tu plataforma de gestion clinica en línea.</p>
                <hr class="my-4">
                <p>Realiza tu nueva consulta aquí...</p>
                <a id="btn-consultas" class="btn btn-primary btn-lg" href="#consultas" role="button">Nueva Consulta</a>
            </div>
        </div>

    </section>

    <!-- registro_doctores -->
    <section id="doctores" class="section">

        <div class="container mt-5">
            <form id="form_doctores" action="registro_doctores.php" method="post">
                <h2>Registro De Doctores</h2>
                <div class="row my-5 d-flex align-content-center">
                    <div class="col-6 mb-3">
                        <label class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre_doctor" placeholder="Nombre completo del doctor..." name="nombre" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Cedula:</label>
                        <input type="text" class="form-control" id="cedula_doctor" placeholder="# de cedula..." name="cedula" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Contacto:</label>
                        <input type="text" class="form-control" id="contacto_doctor" placeholder="# de contacto..." name="contacto" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Especialidad:</label>
                        <input type="text" class="form-control" id="especialidad_doctor" placeholder="Especialista en..." name="especialidad" required>
                    </div>

                    <div class="col-12 mt-3 d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary px-5">Registrar Doctor</button>
                    </div>
                </div>
            </form>
        </div>

    </section>

    <!-- registro_pacientes -->
    <section id="pacientes" class="section">

        <div class="container mt-5">
            <form id="form_pacientes" action="registro_pacientes.php" method="post">
                <h2>Registro De Pacientes</h2>
                <div class="row my-5 d-flex align-content-center">
                    <div class="col-6 mb-3">
                        <label class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre_paciente" placeholder="Nombre completo del paciente..." name="nombre" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Cedula:</label>
                        <input type="text" class="form-control" id="cedula_paciente" placeholder="# de cedula..." name="cedula" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Contacto:</label>
                        <input type="text" class="form-control" id="contacto_paciente" placeholder="# de contacto..." name="contacto" required>
                    </div>

                    <div class="col-12 mt-3 d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary px-5">Registrar Paciente</button>
                    </div>
                </div>
            </form>
        </div>

    </section>

    <!-- registro_enfermedades -->
    <section id="enfermedades" class="section">

        <div class="container mt-5">
            <form id="form_enfermedades" action="registro_enfermedades.php" method="post">
                <h2>Registro De Enfermedades</h2>
                <div class="row my-5 d-flex align-content-center">
                    <div class="col-12 mb-3">
                        <label class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre_enfermedad" placeholder="Nombre de la enfermedad..." name="nombre" required>
                    </div>

                    <div class="col-12 mt-3 d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary px-5">Registrar Enfermedad</button>
                    </div>
                </div>
            </form>
        </div>
    </section>


    <!-- consulta -->
    <section id="consultas" class="section">

        <div class="container mt-5">
            <?php
            include("conexion.php");

            $nombre_paciente = "";
            $id_paciente = "";

            $nombre_doctor = "";
            $especialidad_doctor = "";
            $id_doctor = "";


            /*buscar paciente*/
            if (isset($_POST['buscar_paciente'])) {

                $cedula = $_POST['cedula_paciente'];

                $sql = "SELECT * FROM pacientes WHERE cedula = '$cedula' LIMIT 1";
                $res = mysqli_query($conexion, $sql);

                if ($row = mysqli_fetch_assoc($res)) {
                    $id_paciente = $row['id'];
                    $nombre_paciente = $row['nombre'];
                } else {
                    $nombre_paciente = "No encontrado";
                }
            }


            /*buscar doctor*/
            if (isset($_POST['buscar_doctor'])) {

                $cedula = $_POST['cedula_doctor'];

                $sql = "SELECT * FROM doctores WHERE cedula = '$cedula' LIMIT 1";
                $res = mysqli_query($conexion, $sql);

                if (mysqli_num_rows($res) > 0) {
                    $row = mysqli_fetch_assoc($res);
                    $id_doctor = $row['id'];
                    $nombre_doctor = $row['nombre'];
                    $especialidad_doctor = $row['especialidad'];
                } else {
                    $nombre_doctor = "No encontrado";
                    $especialidad_doctor = "";
                }
            }
            ?>

            <form id="form_consultas" action="" method="post">

                <h2>CONSULTA</h2>

                <!-- Informacion Paciente -->
                <h3>Información Paciente</h3>

                <div class="pas row my-3">

                    <div class="col-6 mb-3">
                        <label class="form-label">Cédula Paciente:</label>
                        <input type="text" class="form-control"
                            name="cedula_paciente"
                            value="<?php echo isset($_POST['cedula_paciente']) ? $_POST['cedula_paciente'] : '' ?>">

                        <button type="submit" name="buscar_paciente" class="btn btn-primary mt-2">
                            Buscar
                        </button>
                    </div>

                    <div class="col-6 mb-3">
                        <label class="form-label">Nombre Paciente:</label>
                        <input type="text" class="form-control" name="nombre_paciente"
                            value="<?php echo htmlspecialchars($nombre_paciente); ?>" readonly>
                    </div>

                    <input type="hidden" name="id_paciente" value="<?php echo $id_paciente; ?>">
                </div>


                <!-- Informacion Doctor -->
                <h3>Información Doctor</h3>

                <div class="doc row my-3">

                    <div class="col-4 mb-3">
                        <label class="form-label">Cédula Doctor:</label>
                        <input type="text" class="form-control"
                            name="cedula_doctor"
                            value="<?php echo isset($_POST['cedula_doctor']) ? $_POST['cedula_doctor'] : '' ?>">

                        <button type="submit" name="buscar_doctor" class="btn btn-primary mt-2">
                            Buscar
                        </button>
                    </div>

                    <div class="col-4 mb-3">
                        <label class="form-label">Nombre Doctor:</label>
                        <input type="text" class="form-control"
                            value="<?php echo $nombre_doctor; ?>"
                            readonly>
                    </div>

                    <div class="col-4 mb-3">
                        <label class="form-label">Especialidad:</label>
                        <input type="text" class="form-control"
                            value="<?php echo $especialidad_doctor; ?>"
                            readonly>
                    </div>

                    <input type="hidden" name="id_doctor" value="<?php echo $id_doctor; ?>">
                </div>


                <!-- Informacion Enfermedad -->

                <div class="col-6 mb-3">
                    <label class="form-label">Enfermedad:</label><br>

                    <select style="width: 400px; height: 25px;" name="id_enfermedad">
                        <?php
                        $sql = "SELECT * FROM enfermedades ORDER BY fecha_registro DESC";
                        $result = $conexion->query($sql);
                        while ($row = $result->fetch_assoc()) {
                            echo '
                            <option value="' . $row['id'] . '">' . $row['nombre'] . '</option>';
                        }
                        ?>
                    </select>
                </div>


                <div class="row my-3">
                    <div class="form-floating">
                        <textarea class="form-control px-3" placeholder="Consulta"
                            name="consulta_texto" id="floatingTextarea2" style="height: 100px"></textarea>
                        <label class="mx-2" for="floatingTextarea2">Consulta:</label>
                    </div>
                </div>



                <div class="col-12 mt-3 d-flex justify-content-center">
                    <button type="submit" name="registrar_consulta" class="btn btn-success px-5">
                        Registrar Consulta
                    </button>
                </div>
            </form>

        </div>

    </section>

    <!-- historial_medico -->
    <section id="historial" class="section">

        <div class="container mt-5">

        </div>

    </section>

</body>

<script>
    $(document).ready(function() {

        $(".btn-inicio").click(function() {
            $("#inicio").show();
            $("#doctores").hide();
            $("#pacientes").hide();
            $("#enfermedades").hide();
            $("#consultas").hide();
            $("#historial").hide();
        })
        $(".btn-doctores").click(function() {
            $("#doctores").show();
            $("#inicio").hide();
            $("#pacientes").hide();
            $("#enfermedades").hide();
            $("#consultas").hide();
            $("#historial").hide();
        })
        $(".btn-pacientes").click(function() {
            $("#pacientes").show();
            $("#inicio").hide();
            $("#doctores").hide();
            $("#enfermedades").hide();
            $("#consultas").hide();
            $("#historial").hide();
        })
        $(".btn-enfermedades").click(function() {
            $("#enfermedades").show();
            $("#inicio").hide();
            $("#doctores").hide();
            $("#pacientes").hide();
            $("#consultas").hide();
            $("#historial").hide();
        })
        $("#btn-consultas").click(function() {
            $("#consultas").show();
            $("#inicio").hide();
            $("#doctores").hide();
            $("#pacientes").hide();
            $("#enfermedades").hide();
            $("#historial").hide();
        })
        $(".btn-historial").click(function() {
            $("#historial").show();
            $("#inicio").hide();
            $("#doctores").hide();
            $("#pacientes").hide();
            $("#enfermedades").hide();
            $("#consultas").hide();
        })
        
    });
</script>

</html>