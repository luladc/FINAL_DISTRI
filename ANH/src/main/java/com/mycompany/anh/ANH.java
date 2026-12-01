/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Project/Maven2/JavaApp/src/main/java/${packagePath}/${mainClassName}.java to edit this template
 */

package com.mycompany.anh;

import java.io.*;
import java.net.*;
import java.rmi.registry.LocateRegistry;
import java.rmi.registry.Registry;
import java.util.Scanner;
/**
 *
 * @author LAB205-12
 */
public class ANH {

    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        System.out.println("=== ANH ===");
        System.out.print("Ingrese placa de vehiculo: ");
        String cod = sc.nextLine().trim();

        try {
            String jsonResponse = consultarGraphQL(placa);

            if (jsonResponse.contains("\"vehiculoPorPlaca\":null")) {
                System.out.println("ERROR: La placa no existe.");
                return;
            }

            String estado = extraerTexto(jsonResponse, "estado");
            
            System.out.println("Encontrada -> Estado: " + estado);

            if (!estado.equals("pendiente")) {
                System.out.println("ERROR: La encomienda no esta pendiente (estado actual: " + estado + ").");
                return;
            }

           
            try (Socket socket = new Socket("127.0.0.1", 5050);
                 PrintWriter out = new PrintWriter(socket.getOutputStream(), true);
                 BufferedReader in = new BufferedReader(new InputStreamReader(socket.getInputStream()))) {

                String respuestaTCP = in.readLine();
                System.out.println("Respuesta Central (TCP): " + respuestaTCP);
            }

        } catch (Exception e) {
            System.out.println("Error en Despacho: " + e.getMessage());
        }
    }

    private static String consultarGraphQL(String cod) throws Exception {
        URL url = new URL("http://127.0.0.1:4000/graphql");
        HttpURLConnection conn = (HttpURLConnection) url.openConnection();
        conn.setRequestMethod("POST");
        conn.setRequestProperty("Content-Type", "application/json");
        conn.setDoOutput(true);

        String query = "{\"query\":\"{ vehiculoPorPlaca(placa: \\\"" + placa + "\\\") { placa estado } }\"}";

        try (OutputStream os = conn.getOutputStream()) {
            os.write(query.getBytes("UTF-8"));
        }

        BufferedReader br = new BufferedReader(new InputStreamReader(conn.getInputStream()));
        StringBuilder sb = new StringBuilder();
        String linea;
        while ((linea = br.readLine()) != null) {
            sb.append(linea);
        }
        br.close();
        return sb.toString();
    }

    private static String extraerTexto(String json, String campo) {
        String buscar = "\"" + campo + "\":\"";
        int inicio = json.indexOf(buscar) + buscar.length();
        int fin = json.indexOf("\"", inicio);
        return json.substring(inicio, fin);
    }

    private static String extraerNumero(String json, String campo) {
        String buscar = "\"" + campo + "\":";
        int inicio = json.indexOf(buscar) + buscar.length();
        int fin = json.indexOf(",", inicio);
        if (fin == -1) fin = json.indexOf("}", inicio);
        return json.substring(inicio, fin).trim();
    }
}
