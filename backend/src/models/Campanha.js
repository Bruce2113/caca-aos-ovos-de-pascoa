const mongoose = require('mongoose');

const CampanhaSchema = new mongoose.Schema({
  shopping: { type: mongoose.Schema.Types.ObjectId, ref:'Shopping', required:true },
  nome: { type:String, required:true },
  descricao: String,
  dataInicio: Date,
  dataFim: Date,
  ativa: { type:Boolean, default:true }
}, { timestamps:true });

module.exports = mongoose.model('Campanha', CampanhaSchema);
