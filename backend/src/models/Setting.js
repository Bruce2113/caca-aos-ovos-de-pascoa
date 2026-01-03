const mongoose = require('mongoose');

const SettingSchema = new mongoose.Schema({
  chave: { type:String, unique:true, required:true },
  valor: { type: mongoose.Schema.Types.Mixed }
}, { timestamps:true });

module.exports = mongoose.model('Setting', SettingSchema);
