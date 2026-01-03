const mongoose = require('mongoose');

const AdminUserSchema = new mongoose.Schema({
  nome: { type:String, required:true },
  email: { type:String, required:true, unique:true },
  senhaHash: { type:String, required:true },
  perfil: { type:String, enum:['MASTER','SUBMASTER'], default:'SUBMASTER' },
  ativo: { type:Boolean, default:true }
}, { timestamps:true });

module.exports = mongoose.model('AdminUser', AdminUserSchema);
