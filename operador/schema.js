const {
    GraphQLObjectType,
    GraphQLString,
    GraphQLInt,
    GraphQLFloat,
    GraphQLList,
    GraphQLNonNull,
    GraphQLSchema
  } = require('graphql');
  
  const pool = require('./database');
  
  const VehiculoType = new GraphQLObjectType({
    name: 'Vehiculo',
    fields: () => ({
      id: { type: GraphQLInt },
      placa: { type: GraphQLString },
      tipo_vehiculo: { type: GraphQLString },
      estado: { type: GraphQLString },
      cupo_diario: { type: GraphQLFloat },
      litros_cargados: { type: GraphQLFloat },
      saldo_disponible: { type: GraphQLInt },
      ultimo_despacho: { type: GraphQLString }
    })
  });
  
  const RootQuery = new GraphQLObjectType({
    name: 'RootQueryType',
    fields: {
      vehiculos: {
        type: new GraphQLList(VehiculoType),
        async resolve() {
          const [rows] = await pool.query('SELECT * FROM vehiculos');
          return rows;
        }
      },
       vehiculosPorPlaca: {
        type: VehiculoType,
        args: {
          placa: { type: new GraphQLNonNull(GraphQLString) }
        },
        async resolve(parent, args) {
          const [rows] = await pool.query(
            'SELECT * FROM vehiculos WHERE placa = ?',
            [args.placa]
          );
          return rows[0] || null;
        }
      },
      vehiculosPorEstado: {
        type: new GraphQLList(VehiculoType),
        args: {
          estado: { type: new GraphQLNonNull(GraphQLString) }
        },
        async resolve(parent, args) {
          const [rows] = await pool.query(
            'SELECT * FROM vehiculos WHERE estado = ?',
            [args.estado]
          );
          return rows;
        }
      }
    }
  });
  
  module.exports = new GraphQLSchema({
    query: RootQuery
  });