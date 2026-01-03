const mongoose = require('mongoose');

const JogadorSchema = new mongoose.Schema({
  nome: String,
  apelido: String,
  email: String,
  telefone: String,
  pontos: { type:Number, default:0 },
  ativo: { type:Boolean, default:true }
}, { timestamps:true });

module.exports = mongoose.model('Jogador', JogadorSchema);
