module.exports = (sequelize, DataTypes) => sequelize.define('User', {
    name: DataTypes.STRING,
    username: { type: DataTypes.STRING, unique: true },
    phone: DataTypes.STRING,
    password: DataTypes.STRING,
    role: { type: DataTypes.ENUM('owner','admin','employee','customer'), defaultValue: 'customer' }
});
