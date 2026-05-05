<?php

namespace models;

require_once("conexion.php");

class replaceModel
{

    public function getAllReplace()
    {
        $stm = Conexion::conector()->prepare("SELECT * FROM reemplazos");
        $stm->execute();
        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function AddReplace($data)
    {
        try {
            $conexion = Conexion::conector();
            $stm = $conexion->prepare("INSERT INTO reemplazos (dni_reemplazo, name_reemplazo, planta_reemplazo, unidad_reemplazo, calidad_reemplazo, motivo_reemplazo, dias_solicitados, desde_reemplazo, hasta_reemplazo, dni_reemplazante, name_reemplazante, es_continuidad, real_ho_extra, solicitante, servicio, foto, extension, observacion_licencia) VALUES (:dni_reemplazo, :name_reemplazo, :planta_reemplazo, :unidad_reemplazo, :calidad_reemplazo, :motivo_reemplazo, :dias_solicitados, :desde_reemplazo, :hasta_reemplazo, :dni_reemplazante, :name_reemplazante, :es_continuidad, :real_ho_extra, :solicitante, :servicio, :foto, :extension, :observacion_licencia)");
            $stm->bindParam(":dni_reemplazo", $data['dni_reemplazo']);
            $stm->bindParam(":name_reemplazo", $data['name_reemplazo']);
            $stm->bindParam(":planta_reemplazo", $data['planta_reemplazo']);
            $stm->bindParam(":unidad_reemplazo", $data['unidad_reemplazo']);
            $stm->bindParam(":calidad_reemplazo", $data['calidad_reemplazo']);
            $stm->bindParam(":motivo_reemplazo", $data['motivo_reemplazo']);
            $stm->bindParam(":dias_solicitados", $data['dias_solicitados']);
            $stm->bindParam(":desde_reemplazo", $data['desde_reemplazo']);
            $stm->bindParam(":hasta_reemplazo", $data['hasta_reemplazo']);
            $stm->bindParam(":dni_reemplazante", $data['dni_reemplazante']);
            $stm->bindParam(":name_reemplazante", $data['name_reemplazante']);
            $stm->bindParam(":es_continuidad", $data['es_continuidad']);
            $stm->bindParam(":real_ho_extra", $data['real_ho_extra']);
            $stm->bindParam(":solicitante", $data['solicitante']);
            $stm->bindParam(":servicio", $data['servicio']);
            $stm->bindParam(":foto", $data['foto']);
            $stm->bindParam(":extension", $data['extension']);
            $stm->bindParam(":observacion_licencia", $data['observacion_licencia']);
            $stm->execute();
            return $conexion->lastInsertId();
        } catch (\PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function AddState($data)
    {
        $stm = Conexion::conector()->prepare("INSERT INTO estados_reemplazos (reemplazo_id, tipo_usuario, nombre_usuario, estado, fecha, observacion) VALUES (:reemplazo_id, :tipo_usuario, :nombre_usuario, :estado, :fecha, :observacion)");
        $stm->bindParam(":reemplazo_id", $data['reemplazo_id']);
        $stm->bindParam(":tipo_usuario", $data['tipo_usuario']);
        $stm->bindParam(":nombre_usuario", $data['nombre_usuario']);
        $stm->bindParam(":estado", $data['estado']);
        $stm->bindParam(":fecha", $data['fecha']);
        $stm->bindParam(":observacion", $data['observacion']);
        return $stm->execute();
    }

    public function replaceService($servicio)
    {
        $stm = Conexion::conector()->prepare("SELECT * FROM reemplazos WHERE servicio=:A");
        $stm->bindParam(":A", $servicio);
        $stm->execute();
        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Métodos adicionales para consultas específicas
    public function getReplaceById($id)
    {
        $stm = Conexion::conector()->prepare("SELECT * FROM reemplazos WHERE id = :id");
        $stm->bindParam(":id", $id);
        $stm->execute();
        return $stm->fetch(\PDO::FETCH_ASSOC);
    }

    public function getStatesByReplace($reemplazo_id)
    {
        $stm = Conexion::conector()->prepare("SELECT * FROM estados_reemplazos WHERE reemplazo_id = :reemplazo_id");
        $stm->bindParam(":reemplazo_id", $reemplazo_id);
        $stm->execute();
        return $stm->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getFileById($id)
    {
        $stm = Conexion::conector()->prepare("SELECT foto, extension FROM reemplazos WHERE id = :id");
        $stm->bindParam(":id", $id);
        $stm->execute();
        return $stm->fetch(\PDO::FETCH_ASSOC);
    }

    public function UpdateReplace($data)
    {
        try {

            $conexion = Conexion::conector();

            $stm = $conexion->prepare("UPDATE reemplazos SET
            dni_reemplazo = :dni_reemplazo,
            name_reemplazo = :name_reemplazo,
            planta_reemplazo = :planta_reemplazo,
            unidad_reemplazo = :unidad_reemplazo,
            calidad_reemplazo = :calidad_reemplazo,
            motivo_reemplazo = :motivo_reemplazo,
            desde_reemplazo = :desde_reemplazo,
            hasta_reemplazo = :hasta_reemplazo,
            dias_solicitados = :dias_solicitados,
            dni_reemplazante = :dni_reemplazante,
            name_reemplazante = :name_reemplazante,
            es_continuidad = :es_continuidad,
            real_ho_extra = :real_ho_extra,
            observacion_licencia = :observacion_licencia,
            indicador = :indicador
            WHERE id = :id");

            $stm->bindParam(":dni_reemplazo", $data['dni_reemplazo']);
            $stm->bindParam(":name_reemplazo", $data['name_reemplazo']);
            $stm->bindParam(":planta_reemplazo", $data['planta_reemplazo']);
            $stm->bindParam(":unidad_reemplazo", $data['unidad_reemplazo']);
            $stm->bindParam(":calidad_reemplazo", $data['calidad_reemplazo']);
            $stm->bindParam(":motivo_reemplazo", $data['motivo_reemplazo']);
            $stm->bindParam(":desde_reemplazo", $data['desde_reemplazo']);
            $stm->bindParam(":hasta_reemplazo", $data['hasta_reemplazo']);
            $stm->bindParam(":dias_solicitados", $data['dias_solicitados']);
            $stm->bindParam(":dni_reemplazante", $data['dni_reemplazante']);
            $stm->bindParam(":name_reemplazante", $data['name_reemplazante']);
            $stm->bindParam(":es_continuidad", $data['es_continuidad']);
            $stm->bindParam(":real_ho_extra", $data['real_ho_extra']);
            $stm->bindParam(":observacion_licencia", $data['observacion_licencia']);
            $stm->bindParam(":indicador", $data['indicador']);
            $stm->bindParam(":id", $data['id']);

            return $stm->execute();
        } catch (\PDOException $e) {

            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}
