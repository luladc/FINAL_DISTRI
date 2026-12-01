using static System.Net.WebRequestMethods;

namespace EstacionServicio
{
    public partial class Form1 : Form
    {
        public Form1()
        {
            InitializeComponent();
        }


        private async void button1_Click(object sender, EventArgs e)
        {
            button1.Enabled = false;
            try
            {
                var d = await EnviarGqlAsync<DatosVehiculos>("{ vehiculos { tipo_vehiculo estado cupo_diario litros_cargados saldo_disponible ultimo_despacho } }", null);
                dgvDatos.DataSource = d.recursos;
            }
            catch (Exception ex) { MessageBox.Show(ex.Message); }
            finally { btnListar.Enabled = true; }
        }

        private async Task<T> EnviarGqlAsync<T>(string query, object variables) where T : class
        {
            const string url = "http://localhost:4000/graphql";
            using (var r = await http.PostAsJsonAsync(url, new { query, variables }))
            {
                if (!r.IsSuccessStatusCode)
                    throw new Exception("HTTP " + (int)r.StatusCode + ": "
                        + await r.Content.ReadAsStringAsync());
                var dato = await r.Content.ReadFromJsonAsync<RespuestaGraphQL<T>>();
                if (dato == null) throw new Exception("Respuesta vacía");
                if (dato.errors != null && dato.errors.Count > 0)
                    throw new Exception(String.Join("; ", dato.errors.Select(x => x.message)));
                if (dato.data == null) throw new Exception("GraphQL sin data");
                return dato.data;
            }
        }
    }

    public class VehiculoGql
    {
        public string tipo_vehiculo { get; set; }
        public string estado { get; set; }
        public int cupo_diario { get; set; }
        public int litros_cargados { get; set; }
        public int saldo_disponible { get; set; }
        public int ultimo_despacho { get; set; }
    }
    public class ErrorGraphQL { public string message { get; set; } }
    public class RespuestaGraphQL<T>
    {
        public T data { get; set; }
        public List<ErrorGraphQL> errors { get; set; }
    }
    public class DatosRecursos { public List<VehiculoGql> recursos { get; set; } }
}
