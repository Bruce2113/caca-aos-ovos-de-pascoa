const mongoose = require('mongoose');

const ShoppingSchema = new mongoose.Schema({
  nome: { type:String, required:true },
  cnpj: String,
  endereco: String,
  emailContato: String,
  telefoneContato: String,
  gpsMapaAtivo: { type:Boolean, default:false }, // toggle do modo mapa/GPS para o jogador
  ativo: { type:Boolean, default:true }
}, { timestamps:true });

module.exports = mongoose.model('Shopping', ShoppingSchema);
