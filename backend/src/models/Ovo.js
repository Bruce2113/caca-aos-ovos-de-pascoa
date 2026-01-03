const mongoose = require('mongoose');

const OvoSchema = new mongoose.Schema({
  campanha: { type: mongoose.Schema.Types.ObjectId, ref:'Campanha', required:true },
  shopping: { type: mongoose.Schema.Types.ObjectId, ref:'Shopping', required:true },
  tipo: { type:String, enum:['NORMAL','DOURADO','ESPECIAL','SUPER'], default:'NORMAL' },
  setor: String,
  latitude: Number,
  longitude: Number,
  raioDeteccao: { type:Number, default:10 },
  status: { type:String, enum:['ATIVO','OCULTO','CAPTURADO','EXPIRADO'], default:'ATIVO' }
}, { timestamps:true });

module.exports = mongoose.model('Ovo', OvoSchema);
