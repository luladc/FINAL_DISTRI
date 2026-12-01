/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */
package com.mycompany.anh;


import java.io.*;
import java.net.*;
import java.sql.*;
/**
 *
 * @author LAB205-12
 */
public class ServidorTCP {
    
    public static void main(String [] args){
        int puerto = 5050;
        String urlBD = "jdbc:mysql://127.0.0.1:3306/bd_despacho";
        
        try(ServerSocket server = new ServerSocket(puerto)){
            System.out.println("Servidor TCP escuchando en el puerto "+ puerto);
            
            while(true){
                Socket cliente = server.accept();
                try(BufferedReader in = new BufferedReader(new InputStreamReader(cliente.getInputStream()));
                      PrintWriter out = new PrintWriter(cliente.getOutputStream(), true)
                        ){
                    String mensaje = in.readLine(); 
                    String[] partes = mensaje.split(";");
                    String cod = partes[0];
                    double costo = Double.parseDouble(partes[1]);

                    String sql = "UPDATE vehiculos estado = 'bloqueado', updated_at = NOW() WHERE placa = ? AND estado = 'habilitado'";
                    try (Connection conn = DriverManager.getConnection(urlBD, "root", "");
                         PreparedStatement ps = conn.prepareStatement(sql)) {
        
                        ps.setString(2, placa);
                        int filas = ps.executeUpdate();

                        if (filas > 0) {
                            out.println("OK: placaa " + placa);
                        } else {
                            out.println("ERROR: La placa no existe");
                        }
                    }
                } catch (Exception e) {
                    System.out.println("Error procesando cliente: " + e.getMessage());
                } finally {
                    cliente.close();
                }}
        } catch (IOException e) {
            System.out.println("Error Servidor TCP: " + e.getMessage());
        }
            }
}
