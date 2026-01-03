const mongoose = require('mongoose');

const BrindeSchema = new mongoose.Schema({
  shopping: { type: mongoose.Schema.Types.ObjectId, ref:'Shopping', required:true },
  nome: { type:String, required:true },
  tipo: { type:String, enum:['FISICO','CUPOM','VOUCHER','INGRESSO','OUTRO'], default:'FISICO' },
  descricao: String,
  quantidadeTotal: Number,
  quantidadeDisponivel: Number,
  ativo: { type:Boolean, default:true }
}, { timestamps:true });

module.exports = mongoose.model('Brinde', BrindeSchema);
