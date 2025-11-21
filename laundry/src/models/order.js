module.exports = (sequelize, DataTypes) => sequelize.define('Order', {
    orderCode: { type: DataTypes.STRING, unique: true },
    serviceType: DataTypes.ENUM('kg','item'),
    weight: DataTypes.DECIMAL(8,2),
    price: DataTypes.DECIMAL(12,2),
    status: { type: DataTypes.ENUM('pending','processing','ready','delivered','completed','cancelled'), defaultValue: 'pending' },
    paymentStatus: { type: DataTypes.ENUM('unpaid','paid','partial'), defaultValue: 'unpaid' }
});
